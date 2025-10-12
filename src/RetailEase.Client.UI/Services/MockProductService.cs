using RetailEase.Client.UI.Models;
using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace RetailEase.Client.UI.Services
{
    public class MockProductService : IProductService
    {
        public Task<IEnumerable<Product>> GetProductsAsync()
        {
            var products = new List<Product>
            {
                new Product { Id = "P001", Name = "POS Terminal A", Description = "Compact POS terminal", Price = 299.99m },
                new Product { Id = "P002", Name = "Receipt Roll", Description = "80mm thermal paper", Price = 2.50m },
                new Product { Id = "P003", Name = "Barcode Scanner", Description = "USB barcode scanner", Price = 49.00m },
                new Product { Id = "P004", Name = "Cash Drawer", Description = "Heavy duty cash drawer", Price = 79.99m }
            };

            return Task.FromResult<IEnumerable<Product>>(products);
        }
    }
}
