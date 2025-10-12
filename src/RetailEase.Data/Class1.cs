using System.Transactions;

namespace RetailEase.Data;

public class StoreTransaction
{
    public Guid Id { get; set; } = Guid.NewGuid();
    public DateTime CreatedUtc { get; set; } = DateTime.UtcNow;
    public string XmlPayload { get; set; }    // per your PDF XML format
    public TransactionStatus Status { get; set; } // Pending, Synced, Failed
    public int RetryCount { get; set; }
    public DateTime? SyncedUtc { get; set; }
}
