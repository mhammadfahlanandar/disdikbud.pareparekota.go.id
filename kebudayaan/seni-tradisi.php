<?php
include("../include/header.php");
?>

<link rel="stylesheet" href="../css/seni-tradisi.css">

<main class="container mt-5 mb-5">
    <h2 class="text-center text-primary mb-3">Seni dan Tradisi Kota Parepare</h2>
    <p class="text-center text-muted mb-5">Melestarikan budaya Bugis-Makassar yang kaya akan tradisi</p>

    <div class="row g-4">
        <?php
        $tradisi = [
            [
                "judul" => "Tari Paduppa",
                "img" => "../img seni/tari paduppa.jpg",
                "deskripsi" => "
                    <p>Tarian tradisional Bugis sebagai bentuk penghormatan dan penyambutan tamu penting. Umumnya dipentaskan pada acara resmi dan kebudayaan.</p>",
                "link" => "https://www.beritasatu.com/sulsel/2822312/lestarikan-budaya-ribuan-pelajar-berbusana-adat-menari-paduppa-di-parepare"
            ],
            [
                "judul" => "Mappadendang",
                "img" => "../img seni/tari mappadendang.jpg",
                "deskripsi" => "
                    <p>Tradisi pesta panen masyarakat Bugis sebagai ungkapan syukur atas hasil bumi. Dilakukan dengan menumbuk padi menggunakan alu dan lesung secara ritmis.</p>",
                "link" => "https://www.facebook.com/metrotv/posts/mappadendang-merupakan-kesenian-tradisional-kota-parepare-sulawesi-selatan-kesen/3089975867682678/"
            ],
            [
                "judul" => "Mappalili",
                "img" => "../img seni/mappalili.jpg",
                "deskripsi" => "
                    <p>Upacara adat menjelang musim tanam untuk memohon keselamatan dan hasil panen yang baik. Dihadiri oleh masyarakat, tokoh adat, dan pemangku pemerintahan.</p>",
                "link" => "https://www.facebook.com/metrotv/posts/mappadendang-merupakan-kesenian-tradisional-kota-parepare-sulawesi-selatan-kesen/3089975867682678/"
            ],
            [
                "judul" => "Tari Kolosal Assenna Parepare",
                "img" => "../img seni/assenna.jpg",
                "deskripsi" => "
                    <p>Tarian massal yang menggambarkan semangat generasi muda Parepare. Biasanya ditampilkan dalam perayaan HUT Kota Parepare.</p>",
                "link" => "https://pareparetourism.id/berita/tari-kolosal-assenna-parepare-berhasil-memukau-para-tamu-undangan-di-hut-kota-parepare"
            ],
            [
                "judul" => "Pawai Budaya",
                "img" => "../img seni/pawai.jpg",
                "deskripsi" => "
                    <p>Pawai budaya Kota Parepare secara rutin diadakan sebagai bagian dari Pekan Kebudayaan Daerah dan menjadi salah satu acara utama dalam perayaan hari ulang tahun kota.</p>",
                "link" => "https://www.facebook.com/wiwiyanti.said/videos/pawai-budaya-mappenre-botting-kota-parepare-sulawesi-selatan/1059695016379876/"
            ],
            [
                "judul" => "Festival Salo Karajae",
                "img" => "../img seni/salo karajae.jpg",
                "deskripsi" => "
                    <p>Festival Salo Karajae adalah sebuah acara budaya maritim terbesar di Sulawesi Selatan yang diadakan setiap tahun di Parepare, Sulawesi Selatan, sejak tahun 2006. Festival ini menampilkan berbagai atraksi budaya, kompetisi tradisional (seperti lomba dayung, sandeq, dan mancing), serta konser musik. Festival ini bertujuan untuk mempromosikan Parepare sebagai pusat wisata bahari nasional dan telah masuk dalam 100 Karisma Event Nusantara oleh Kementerian Pariwisata dan Ekonomi Kreatif.</p>",
                "link" => "https://indonesia.travel/gb/en/events/event-detail/salo-karajae-festival/"
            ],
            [
                "judul" => "Ritual To Lotang",
                "img" => "../img seni/tolotang.jpg",
                "deskripsi" => "
                    <p>Ritual tahunan masyarakat To Lotang sebagai bentuk penghormatan terhadap leluhur dan menjaga nilai-nilai spiritual warisan budaya.</p>",
                "link" => "https://journal.alhikam.net/index.php/jrm/article/view/22/27"
            ],
        ];

        foreach($tradisi as $item): ?>
            <div class="col-md-6">
                <div class="card h-100 shadow-sm fade-card">
                    <img src="<?= $item['img'] ?>" class="card-img-top" alt="<?= $item['judul'] ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= $item['judul'] ?></h5>
                        <div class="card-text"><?= $item['deskripsi'] ?></div>
                        <a href="<?= $item['link'] ?>" target="_blank" class="btn btn-sm btn-primary">Lihat Selengkapnya</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include("../include/footer.php"); ?>

<!-- ANIMASI SCROLL -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const cards = document.querySelectorAll('.fade-card');
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.2 });
    cards.forEach(card => observer.observe(card));
});
</script>
