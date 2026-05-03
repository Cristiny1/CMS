<?php
$success = flash('success');
$error = flash('error');
$warning = flash('warning');
$info = flash('info');
?>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible" role="alert">
        <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
        <?= e($success) ?>
        <button type="button" class="close" onclick="this.parentElement.style.display='none'" style="float: right; background: none; border: none; font-size: 1.25rem; cursor: pointer;">&times;</button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible" role="alert">
        <i class="fas fa-exclamation-triangle" style="margin-right: 8px;"></i>
        <?= e($error) ?>
        <button type="button" class="close" onclick="this.parentElement.style.display='none'" style="float: right; background: none; border: none; font-size: 1.25rem; cursor: pointer;">&times;</button>
    </div>
<?php endif; ?>

<?php if ($warning): ?>
    <div class="alert alert-warning alert-dismissible" role="alert">
        <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
        <?= e($warning) ?>
        <button type="button" class="close" onclick="this.parentElement.style.display='none'" style="float: right; background: none; border: none; font-size: 1.25rem; cursor: pointer;">&times;</button>
    </div>
<?php endif; ?>

<?php if ($info): ?>
    <div class="alert alert-info alert-dismissible" role="alert">
        <i class="fas fa-bell" style="margin-right: 8px;"></i>
        <?= e($info) ?>
        <button type="button" class="close" onclick="this.parentElement.style.display='none'" style="float: right; background: none; border: none; font-size: 1.25rem; cursor: pointer;">&times;</button>
    </div>
<?php endif; ?>

<style>
.alert {
    padding: 1rem 1.25rem;
    margin-bottom: 1rem;
    border-radius: 8px;
    position: relative;
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.alert-success {
    background: #f0fdf4;
    border-left: 4px solid #22c55e;
    color: #166534;
}

.alert-danger {
    background: #fef2f2;
    border-left: 4px solid #ef4444;
    color: #991b1b;
}

.alert-warning {
    background: #fffbeb;
    border-left: 4px solid #f59e0b;
    color: #92400e;
}

.alert-info {
    background: #eff6ff;
    border-left: 4px solid #3b82f6;
    color: #1e40af;
}

.close {
    background: transparent;
    border: none;
    font-size: 1.5rem;
    font-weight: bold;
    line-height: 1;
    color: inherit;
    opacity: 0.5;
    cursor: pointer;
    padding: 0 0.5rem;
    transition: opacity 0.2s;
}

.close:hover {
    opacity: 1;
}

.alert i {
    margin-right: 0.5rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                alert.style.transition = 'all 0.3s ease-out';
                setTimeout(() => {
                    if (alert && alert.parentElement) {
                        alert.remove();
                    }
                }, 300);
            }
        }, 5000);
    });
});
</script>
