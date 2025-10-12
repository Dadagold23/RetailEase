using Avalonia;
using System;

namespace RetailEase.Client.UI
{
    internal class Program
    {
        // Entry point. Avoid using Avalonia, third-party APIs, or
        // SynchronizationContext-reliant code before BuildAvaloniaApp() is called.
        [STAThread]
        public static void Main(string[] args)
            => BuildAvaloniaApp()
                .StartWithClassicDesktopLifetime(args);

        // Avalonia configuration — do not remove.
        // Also used by Avalonia XAML previewer and visual designer.
        public static AppBuilder BuildAvaloniaApp()
            => AppBuilder.Configure<App>()
                .UsePlatformDetect()
                .WithInterFont()
                .LogToTrace();
    }
}
