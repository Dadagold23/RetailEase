using Avalonia.Controls;  // for dialog window
using Avalonia.Threading; // for Dispatcher..UI.Thread
using RetailEase.Client.UI.Infrastructure;
using RetailEase.Client.UI.Models;
using RetailEase.Client.UI.Services;
using System;
using System.Collections.ObjectModel;
using System.Linq;
using System.Threading.Tasks;
using System.Windows.Input;

namespace RetailEase.Client.UI.ViewModels
{
    public class MainViewModel : BaseViewModel
    {
        private readonly IProductService _productService;

        public ObservableCollection<Product> Products { get; } = new();
        public ObservableCollection<CartItem> CartItems { get; } = new();

        public ICommand AddToCartCommand { get; }
        public ICommand RemoveFromCartCommand { get; }
        public ICommand CheckoutCommand { get; }
        public ICommand ClearCartCommand { get; }
        public ICommand RefreshProductsCommand { get; }

        public MainViewModel() : this(new MockProductService()) { }

        public MainViewModel(IProductService productService)
        {
            _productService = productService;

            AddToCartCommand = new RelayCommand(p => AddToCart(p as Product));
            RemoveFromCartCommand = new RelayCommand(ci => RemoveFromCart(ci as CartItem));
            CheckoutCommand = new RelayCommand(_ => Checkout(), _ => CartItems.Any());
            ClearCartCommand = new RelayCommand(_ => ClearCart());
            RefreshProductsCommand = new RelayCommand(async _ => await LoadProductsAsync());

            // Load products on startup (background)
            _ = LoadProductsAsync();
        }

        private async Task LoadProductsAsync()
        {
            var products = await _productService.GetProductsAsync();

            await Dispatcher.UIThread.InvokeAsync(() =>
            {
                Products.Clear();
                foreach (var p in products)
                    Products.Add(p);
            });
        }

        private void AddToCart(Product? p)
        {
            if (p == null) return;

            var existing = CartItems.FirstOrDefault(ci => ci.Product.Id == p.Id);
            if (existing != null)
                existing.Quantity++;
            else
                CartItems.Add(new CartItem { Product = p, Quantity = 1 });

            RaisePropertyChanged(nameof(CartTotalText));
            (CheckoutCommand as RelayCommand)?.RaiseCanExecuteChanged();
        }

        private void RemoveFromCart(CartItem? ci)
        {
            if (ci == null) return;
            CartItems.Remove(ci);
            RaisePropertyChanged(nameof(CartTotalText));
            (CheckoutCommand as RelayCommand)?.RaiseCanExecuteChanged();
        }

        private void ClearCart()
        {
            CartItems.Clear();
            RaisePropertyChanged(nameof(CartTotalText));
            (CheckoutCommand as RelayCommand)?.RaiseCanExecuteChanged();
        }

        private async void Checkout()
        {
            var total = CartItems.Sum(ci => ci.Quantity * ci.Product.Price);

            // Avalonia has no b.UI.lt-in MessageBox — show a temporary dialog
            var dialog = new Window
            {
                Width = 320,
                Height = 180,
                Title = "Checkout Complete",
                Content = new TextBlock
                {
                    Text = $"Checkout complete.\nTotal: {total:C}",
                    VerticalAlignment = Avalonia.Layout.VerticalAlignment.Center,
                    HorizontalAlignment = Avalonia.Layout.HorizontalAlignment.Center
                }
            };

            // ✅ Corrected line:
            var mainWindow = (App.Current?.ApplicationLifetime as
                Avalonia.Controls.ApplicationLifetimes.IClassicDesktopStyleApplicationLifetime)?.MainWindow;

            await dialog.ShowDialog(mainWindow);

            ClearCart();
        }

        public string CartTotalText =>
            $"Total: {CartItems.Sum(ci => ci.Quantity * ci.Product.Price):C}";
    }
}
