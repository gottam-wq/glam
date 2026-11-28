</main>
<?php if (!empty($has_lightbox)): ?>
<div id="lb" role="dialog" aria-modal="true" aria-label="Photo viewer"><button class="x" type="button" aria-label="Close">&times;</button><button class="pv" type="button" aria-label="Previous">&lsaquo;</button><img alt=""><button class="nx" type="button" aria-label="Next">&rsaquo;</button><p></p></div>
<?php endif; ?>
<footer class="ft"><div class="wrap"><div class="fg">
<div><a class="logo fl" href="<?= e(page_url('home')) ?>"><i class="lgh ph" data-img="brand/logo"></i><span><?= e(SITE_NAME) ?></span></a><p>Bridal makeup, hair, skin and nails by artists who obsess over the final detail.</p><a class="btn f" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a></div>
<div><h4>Explore</h4><?php foreach (PAGES as $key => $p): ?><a href="<?= e(page_url($key)) ?>"><?= e($p['label']) ?></a><?php endforeach; ?></div>
<div><h4>Services</h4><a href="<?= e(page_url('services')) ?>">Bridal makeup</a><a href="<?= e(page_url('services')) ?>">Hair artistry</a><a href="<?= e(page_url('services')) ?>">Skin rituals</a><a href="<?= e(page_url('services')) ?>">Nail couture</a><a href="<?= e(page_url('services')) ?>">Mehndi</a><a href="<?= e(page_url('services')) ?>">Threading &amp; wax</a></div>
<div><h4>Visit &amp; contact</h4><p>Owner: <?= e(OWNER_NAME) ?></p><p><?= e(SITE_ADDRESS) ?></p><a href="tel:<?= e(PHONE_TEL) ?>"><?= e(PHONE_DISPLAY) ?></a><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a><a href="<?= e(instagram_url()) ?>" target="_blank" rel="noopener">Instagram @<?= e(INSTAGRAM) ?></a><p style="margin-top:10px">Open <?= e(strtolower(OPEN_HOURS[0]) . substr(OPEN_HOURS, 1)) ?></p></div>
</div><div class="fb"><span>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</span><a href="#top" id="totop">Back to top &uarr;</a></div></div></footer>

<a class="wf" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><svg viewBox="0 0 32 32" width="30" height="30" fill="#fff" aria-hidden="true"><path d="M16 3C8.8 3 3 8.7 3 15.8c0 2.3.6 4.5 1.8 6.4L3 29l7-1.8a13 13 0 0 0 6 1.5c7.2 0 13-5.8 13-12.9S23.200 3 16 3zm0 23.700c-1.900 0-3.800-.5-5.400-1.500l-.4-.2-4.100 1.100 1.100-4-.3-.4a10.600 10.600 0 0 1-1.600-5.600C5.300 9.900 10.100 5.200 16 5.200S26.700 9.900 26.700 15.800 21.900 26.700 16 26.700zm5.900-7.900c-.3-.2-1.900-.9-2.200-1s-.5-.2-.7.200-.8 1-1 1.200-.4.200-.7.100a8.700 8.700 0 0 1-4.300-3.800c-.3-.6.300-.5.900-1.700.1-.2 0-.4 0-.5l-1-2.300c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.6.100-.9.400s-1.200 1.100-1.200 2.800 1.200 3.300 1.400 3.500 2.400 3.700 5.800 5.100c2.100.9 2.900.9 3.900.8.600-.1 1.900-.8 2.200-1.500s.3-1.400.2-1.500-.3-.2-.6-.4z"/></svg></a>
<script src="<?= e(asset_url('js/main.js?v=11')) ?>"></script>
</body>
</html>
