<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<section class="se-page-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Contact</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-2">Hubungi ShopEase</h1>
        <p class="lead text-white-50 mb-0" style="max-width: 640px;">
            Punya pertanyaan seputar produk, ketersediaan stok, atau pesanan Anda? Kirim pesan melalui formulir di bawah ini.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Informasi Kontak & FAQ -->
            <div class="col-lg-5">
                <div class="se-card p-4 mb-4">
                    <span class="se-section-eyebrow">Informasi Toko</span>
                    <h4 class="fw-bold mb-3">Saluran Layanan Pelanggan</h4>
                    <p class="text-muted small mb-4">
                        Tim layanan pelanggan ShopEase siap membantu kebutuhan belanja Anda setiap hari kerja.
                    </p>

                    <div class="d-grid gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-3 p-2 bg-primary bg-opacity-10 text-primary fs-5">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div>
                                <div class="fw-bold small">Alamat Toko (Contoh)</div>
                                <div class="text-muted small">Jl. Teknologi Web No. 10, Kec. Sukolilo, Surabaya, Jawa Timur 60111</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-3 p-2 bg-primary bg-opacity-10 text-primary fs-5">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div>
                                <div class="fw-bold small">Email Resmi</div>
                                <div class="text-muted small">halo@shopease.id</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-3 p-2 bg-primary bg-opacity-10 text-primary fs-5">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div>
                                <div class="fw-bold small">Telepon / WhatsApp</div>
                                <div class="text-muted small">(021) 555-0192</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-3 p-2 bg-primary bg-opacity-10 text-primary fs-5">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                            <div>
                                <div class="fw-bold small">Jam Operasional</div>
                                <div class="text-muted small">Senin – Sabtu: 08.00 – 20.00 WIB<br>Minggu &amp; Hari Libur: Tutup</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ Singkat -->
                <div class="se-card p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-question-circle text-primary me-2"></i>Pertanyaan Umum</h5>
                    <div class="accordion accordion-flush" id="faqAccordion">
                        <?php foreach ($faqs as $idx => $faq): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faqHeading<?= $idx ?>">
                                    <button
                                        class="accordion-button <?= $idx > 0 ? 'collapsed' : '' ?> px-0 fw-semibold small"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#faqCollapse<?= $idx ?>"
                                        aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>"
                                        aria-controls="faqCollapse<?= $idx ?>"
                                    >
                                        <?= esc($faq['q']) ?>
                                    </button>
                                </h2>
                                <div
                                    id="faqCollapse<?= $idx ?>"
                                    class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>"
                                    aria-labelledby="faqHeading<?= $idx ?>"
                                    data-bs-parent="#faqAccordion"
                                >
                                    <div class="accordion-body px-0 pt-1 text-muted small">
                                        <?= esc($faq['a']) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Form Kontak -->
            <div class="col-lg-7">
                <div class="se-card p-4 p-lg-5 h-100">
                    <span class="se-section-eyebrow">Kirim Pesan</span>
                    <h3 class="fw-bold mb-2">Formulir Kontak</h3>
                    <p class="text-muted small mb-4">
                        Lengkapi formulir di bawah ini. Sistem menerapkan validasi server-side dan proteksi CSRF dari CodeIgniter 4.
                    </p>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                            <i class="bi bi-check-circle-fill fs-5"></i>
                            <div><?= esc(session()->getFlashdata('success')) ?></div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php $errors = session()->getFlashdata('errors') ?? []; ?>

                    <form action="<?= site_url('contact') ?>" method="post" novalidate>
                        <?= csrf_field() ?>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                    id="name"
                                    name="name"
                                    value="<?= old('name') ?>"
                                    placeholder="Masukkan nama Anda"
                                    required
                                >
                                <?php if (isset($errors['name'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['name']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold small">Alamat Email <span class="text-danger">*</span></label>
                                <input
                                    type="email"
                                    class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                    id="email"
                                    name="email"
                                    value="<?= old('email') ?>"
                                    placeholder="nama@contoh.com"
                                    required
                                >
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['email']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <label for="subject" class="form-label fw-semibold small">Subjek Pesan <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control <?= isset($errors['subject']) ? 'is-invalid' : '' ?>"
                                    id="subject"
                                    name="subject"
                                    value="<?= old('subject') ?>"
                                    placeholder="Misal: Pertanyaan stok produk atau informasi pengiriman"
                                    required
                                >
                                <?php if (isset($errors['subject'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['subject']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label fw-semibold small">Isi Pesan <span class="text-danger">*</span></label>
                                <textarea
                                    class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>"
                                    id="message"
                                    name="message"
                                    rows="5"
                                    placeholder="Tuliskan pertanyaan atau masukan Anda secara lengkap..."
                                    required
                                ><?= old('message') ?></textarea>
                                <?php if (isset($errors['message'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['message']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold rounded-3">
                                    <i class="bi bi-send me-2"></i>Kirim Pesan
                                </button>
                                <a href="<?= site_url('/') ?>" class="btn btn-outline-secondary px-4 py-2 ms-2 rounded-3">
                                    Kembali ke Home
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
