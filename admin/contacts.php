<?php
require_once 'includes/header.php';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM contacts WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Get all contacts
$result = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
?>

<h2 class="fw-bold mb-4">Contact Messages</h2>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-envelope me-2"></i>All Messages</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($contact = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $contact['id']; ?></td>
                        <td><?php echo htmlspecialchars($contact['name']); ?></td>
                        <td>
                            <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>" class="text-decoration-none">
                                <?php echo htmlspecialchars($contact['email']); ?>
                            </a>
                        </td>
                        <td><?php echo substr(htmlspecialchars($contact['message']), 0, 100) . '...'; ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($contact['created_at'])); ?></td>
                        <td>
                            <a href="contacts.php?delete=<?php echo $contact['id']; ?>" class="btn btn-sm btn-outline-danger" 
                               onclick="return confirm('Delete this message?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if ($result->num_rows === 0): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No messages found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
</div>

<?php require_once 'includes/footer.php'; ?>
