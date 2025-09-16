<?php
// Fetch all research papers/thesis
$stmt = $pdo->query("SELECT * FROM research_papers ORDER BY upload_date DESC");
$papers = $stmt->fetchAll();
?>

<div class="card">
    <div class="card-header">
        <i class="fas fa-list"></i> Uploaded Content
    </div>
    <div class="card-body">
        <?php if (count($papers) > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Type</th>
                        <th>Professor</th>
                        <th>Upload Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($papers as $paper): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($paper['title']); ?></td>
                        <td><?php echo htmlspecialchars($paper['author']); ?></td>
                        <td><span class="badge badge-<?php echo $paper['category'] === 'Thesis' ? 'primary' : 'success'; ?>"><?php echo htmlspecialchars($paper['category']); ?></span></td>
                        <td><?php echo htmlspecialchars($paper['professor']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($paper['upload_date'])); ?></td>
                        <td class="action-buttons">
                            <a href="view-item.php?id=<?php echo $paper['id']; ?>" class="btn btn-view" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="edit-content.php?id=<?php echo $paper['id']; ?>" class="btn btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="delete-content.php" method="POST" class="d-inline">
                                <input type="hidden" name="id" value="<?php echo $paper['id']; ?>">
                                <button type="submit" class="btn btn-delete" title="Delete" onclick="return confirm('Are you sure you want to delete this item?');">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="no-data">
            <i class="fas fa-inbox"></i>
            <p>No content uploaded yet.</p>
        </div>
        <?php endif; ?>
    </div>
</div>