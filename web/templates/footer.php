<?php
$footerStats=['notes'=>0,'answers'=>0];
if(isset($conn)){$fs=$conn->query('SELECT (SELECT COUNT(*) FROM questions) notes,(SELECT COUNT(*) FROM answers) answers');if($fs)$footerStats=$fs->fetch_assoc();}
?>
    </div>
</div>
<footer class="main-footer">
 <div class="container footer-grid">
  <div class="footer-col brand"><a href="/index.php" class="logo-text">Блокнот<span class="logo-accent">.ORG</span></a><p>&copy; <?=date('Y')?> Блокнот. Все права защищены.</p></div>
  <div class="footer-col info"><h4>Информация</h4><ul><li><a href="/privacy.php">Политика конфиденциальности</a></li><li><a href="/agreement.php">Пользовательское соглашение</a></li></ul></div>
  <div class="footer-col contact"><h4>Связаться с нами</h4><a href="/user/support.php" class="contact-mail">Написать в поддержку</a></div>
  <div class="footer-col stats"><h4>Статистика сайта</h4><p><strong><?= (int)$footerStats['notes'] ?></strong> заметок</p><p><strong><?= (int)$footerStats['answers'] ?></strong> решений</p></div>
 </div>
</footer>
<script src="/assets/js/portfolio.js" defer></script>
<?php require_once __DIR__.'/../core/wdsr-attribution.php'; echo wdsr_attribution_html(); ?>
</body></html>
<?php if(ob_get_level()>0)ob_end_flush(); ?>
