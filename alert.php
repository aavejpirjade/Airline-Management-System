<!-- alert.php -->
<?php if (!empty($message)): ?>
    <?php
        $class = (stripos($message, 'error') !== false)
            ? 'msg error alert-box'
            : 'msg success alert-box';
    ?>
    <div class="<?php echo $class; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>
