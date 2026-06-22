<?php

namespace App\Http\Controllers\Installer;

use App\Http\Controllers\Controller;
use App\Services\Installer\DatabaseTester;
use App\Services\Installer\EnvironmentWriter;
use App\Services\Installer\InstallationRunner;
use App\Services\Installer\InstalledState;
use Illuminate\Http\Request;
use Throwable;

class InstallController extends Controller
{
    public function __construct(protected InstalledState $installedState)
    {
        if ($this->installedState->isInstalled() && !app()->environment('local')) {
            abort(403, 'RetailEase is already installed.');
        }
    }

    public function welcome()
    {
        return view('installer.welcome');
    }

    public function requirements()
    {
        $requirements = [
            'PHP >= 8.2' => version_compare(PHP_VERSION, '8.2.0', '>='),
            'OpenSSL Extension' => extension_loaded('openssl'),
            'PDO Extension' => extension_loaded('pdo'),
            'Mbstring Extension' => extension_loaded('mbstring'),
            'Tokenizer Extension' => extension_loaded('tokenizer'),
            'XML Extension' => extension_loaded('xml'),
            'Ctype Extension' => extension_loaded('ctype'),
            'JSON Extension' => extension_loaded('json'),
            'BCMath Extension' => extension_loaded('bcmath'),
            'Fileinfo Extension' => extension_loaded('fileinfo'),
            'Storage Writable' => is_writable(storage_path()),
            'Bootstrap Cache Writable' => is_writable(base_path('bootstrap/cache')),
        ];

        return view('installer.requirements', compact('requirements'));
    }

    public function database()
    {
        return view('installer.database');
    }

    public function saveDatabase(Request $request, DatabaseTester $databaseTester, EnvironmentWriter $environmentWriter)
    {
        $validated = $request->validate([
            'db_host' => ['required', 'string'],
            'db_port' => ['required', 'string'],
            'db_database' => ['required', 'string'],
            'db_username' => ['required', 'string'],
            'db_password' => ['nullable', 'string'],
        ]);

        $result = $databaseTester->test($validated);

        if (!$result['ok']) {
            return back()
                ->withInput()
                ->with('error', 'Database connection failed: ' . $result['message']);
        }

        $environmentWriter->writeDatabaseConfig($validated);

        session(['installer.database' => $validated]);

        return redirect()->route('install.admin')->with('success', 'Database settings saved and verified.');
    }

    public function admin()
    {
        return view('installer.admin');
    }

    public function saveAdmin(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        session(['installer.admin' => $validated]);

        return redirect()->route('install.business')->with('success', 'Admin account details saved.');
    }

    public function business()
    {
        return view('installer.business');
    }

    public function saveBusiness(Request $request)
    {
        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'store_name' => ['required', 'string', 'max:255'],
            'store_code' => ['required', 'string', 'max:100'],
            'currency' => ['required', 'string', 'max:10'],
            'receipt_footer' => ['nullable', 'string'],
        ]);

        session(['installer.business' => $validated]);

        return redirect()->route('install.finish')->with('success', 'Business setup saved.');
    }

    public function finish()
    {
        $database = session('installer.database', []);
        $admin = session('installer.admin', []);
        $business = session('installer.business', []);

        return view('installer.finish', compact('database', 'admin', 'business'));
    }

    public function install(InstallationRunner $installationRunner)
    {
        $database = session('installer.database');
        $admin = session('installer.admin');
        $business = session('installer.business');

        if (!$database || !$admin || !$business) {
            return redirect()->route('install.welcome')->with('error', 'Installer session is incomplete.');
        }

        try {
            $installationRunner->run($database, $admin, $business);
            $this->installedState->markInstalled();

            session()->forget('installer');

            return redirect()->route('login')->with('success', 'RetailEase installed successfully.');
        } catch (Throwable $e) {
            return back()->with('error', 'Installation failed: ' . $e->getMessage());
        }
    }
}
