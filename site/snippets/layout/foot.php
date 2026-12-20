
<?php // move to a separate js file and call it in the head snippet?>

<?= js('assets/js/modal.js?version=' . filemtime(kirby()->root('index') . '/assets/js/modal.js')) ?>
<?= js('assets/js/avatar-stack.js?version=' . filemtime(kirby()->root('index') . '/assets/js/avatar-stack.js')) ?>

<?= js('assets/js/menu.js?version=' . filemtime(kirby()->root('index') . '/assets/js/menu.js')) ?>
<?php if ($kirby->option('neuraflow.active')) : ?>
<script async defer>
window.neurabotConfig = {
neurabotConfigId: "<?= $kirby->option('neuraflow.botId') ?>",
mode: "FLOATING",
};
</script>
<script async type="module" src="https://prod-chat-app.neurabot.neuraflow.de/embed-loader.js"></script>
<?php endif ?>

</body>
</html>
