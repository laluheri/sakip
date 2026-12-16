<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Masuk ke Portal SAKIP Kabupaten Lombok Utara.">
<title>Masuk | SAKIP LOTARA Versi 2</title>
<link rel="icon" href="<?= esc(base_url('favicon.ico')) ?>?v=lotara">
<link rel="stylesheet" href="<?= esc(base_url('assets/landing/css/lotara-login.css'), 'attr') ?>?v=3">
<link rel="stylesheet" href="<?= esc(base_url('assets/landing/css/lotara-font.css'), 'attr') ?>">
</head>
<body>
<main class="login-shell">
    <section class="identity" aria-label="Tentang SAKIP Lombok Utara">
        <a class="brand" href="/">
            <span class="brand-emblem"><img src="<?= esc(base_url('assets/img/logo_lotara.png'), 'attr') ?>" alt="Lambang Kabupaten Lombok Utara"></span>
            <span><span class="brand-region">PEMERINTAH KABUPATEN LOMBOK UTARA</span><strong>SAKIP <em>LOTARA</em> <span class="brand-version">Versi 2</span></strong><small>Bagian Organisasi Sekretariat Daerah</small></span>
        </a>
        <div class="identity-content">
            <div class="eyebrow"><span></span> PORTAL AKUNTABILITAS KINERJA</div>
            <h1>Kinerja terukur.<br> <span>Pemerintahan<br> lebih akuntabel.</span></h1>
            <p class="system-name">Sistem Akuntabilitas Kinerja Instansi Pemerintah</p>
            <p class="intro">Mengintegrasikan perencanaan, pengukuran, pelaporan, dan evaluasi kinerja perangkat daerah untuk tata kelola pemerintahan yang transparan dan berorientasi hasil.</p>
            <div class="vision"><span class="vision-line"></span><span>Bersatu untuk Kabupaten Lombok Utara Semakin Maju.</span></div>
        </div>
        <footer class="identity-footer"><span>&copy; <?= date('Y') ?> Pemerintah Kabupaten Lombok Utara</span><a href="mailto:bagianorganisasi@lombokutarakab.go.id">Bantuan operator &nearr;</a></footer>
    </section>
    <section class="sign-in" aria-label="Masuk ke portal">
        <div class="form-wrap">
            <a class="back" href="/">&larr; Kembali ke beranda</a>
            <div class="login-card">
                <div class="card-icon" aria-hidden="true"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2l8 3v6c0 5-3.4 8.7-8 11-4.6-2.3-8-6-8-11V5l8-3z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg></div>
                <h2>Selamat datang</h2>
                <p class="subtitle">Masuk menggunakan akun Portal SAKIP Anda.</p>
                <form id="login-form" method="post" action="/auth/dologin">
                    <label for="username">Username</label>
                    <div class="field"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.2"/><path d="M5 20v-2a7 7 0 0 1 14 0v2z"/></svg><input id="username" name="username" autocomplete="username" placeholder="Masukkan username" required></div>
                    <label class="password-label" for="password">Kata sandi</label>
                    <div class="field"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg><input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required><button class="toggle" id="toggle-password" type="button" aria-label="Tampilkan kata sandi" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z"/><circle cx="12" cy="12" r="2.5"/></svg></button></div>
                    <div class="password-help"><a href="mailto:bagianorganisasi@lombokutarakab.go.id?subject=Bantuan%20akun%20SAKIP">Lupa kata sandi?</a></div>
                    <div id="response" role="status" aria-live="polite"></div>
                    <button id="submit" class="submit" type="submit">Masuk ke aplikasi <span aria-hidden="true">&rarr;</span></button>
                </form>
                <div class="public-access">
                    <p>Ingin melihat informasi kinerja tanpa masuk?</p>
                    <a class="public-link" href="/#kinerja"><span class="chart-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 4v16h16M8 16v-4m5 4V8m5 8V5"/></svg></span><span><strong>Portal Kinerja Perangkat Daerah</strong><small>Rekapitulasi dan capaian kinerja publik</small></span><span class="arrow">&nearr;</span></a>
                </div>
            </div>
            <p class="footnote">Layanan resmi Pemerintah Kabupaten Lombok Utara</p>
        </div>
    </section>
</main>
<script>
(function(){
    const form=document.getElementById('login-form'), password=document.getElementById('password'), toggle=document.getElementById('toggle-password'), submit=document.getElementById('submit'), response=document.getElementById('response');
    toggle.addEventListener('click', function(){
        const show=password.type==='password';password.type=show?'text':'password';
        toggle.setAttribute('aria-pressed',String(show));toggle.setAttribute('aria-label',show?'Sembunyikan kata sandi':'Tampilkan kata sandi');
    });
    form.addEventListener('submit',async function(e){
        e.preventDefault(); if(submit.disabled)return;
        submit.disabled=true;submit.textContent='Sedang masuk...';response.textContent='';response.className='';
        try{
            const res=await fetch(form.action,{method:'POST',body:new FormData(form),credentials:'same-origin'});
            const data=await res.json();
            if(data.status==='ok'){response.textContent=data.message||'Berhasil masuk';response.className='success';location.assign(data.redirect||"/apps/dashboard");return;}
            response.textContent=data.message||'Username atau kata sandi tidak sesuai.';response.className='error';
        }catch(error){response.textContent='Login belum berhasil. Silakan coba kembali.';response.className='error';}
        finally{submit.disabled=false;submit.innerHTML='Masuk ke aplikasi <span aria-hidden="true">&rarr;</span>';}
    });
})();
</script>
</body>
</html>
