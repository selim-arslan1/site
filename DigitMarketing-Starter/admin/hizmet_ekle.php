<!-- ekleme silme güncelleme işlemleri buradan yapılıyor.
(tam yeri; http://localhost/DigitMarketing-Starter/admin/hizmet_ekle.php) -->
<?php
include("../includes/baglan.php");
$duzenle_id = 0;
$duzenle_baslik = "";
$duzenle_aciklama = "";

if (isset($_GET["duzenle"])) {
    $duzenle_id = intval($_GET["duzenle"]);
    $cek = mysqli_query($baglanti, "SELECT * FROM hizmetler WHERE id=$duzenle_id");
    $row = mysqli_fetch_assoc($cek);

    $duzenle_baslik = $row["baslik"];
    $duzenle_aciklama = $row["aciklama"];
}

/* === SİLME İŞLEMİ === */
if (isset($_GET["sil"])) {
    $id = intval($_GET["sil"]);
    mysqli_query($baglanti, "DELETE FROM hizmetler WHERE id=$id");
    header("Location: hizmet_ekle.php");
    exit;
}
/* === DÜZENLEME İÇİN VERİ ÇEKME === */
$duzenle_id = 0;
$duzenle_baslik = "";
$duzenle_aciklama = "";

if (isset($_GET["duzenle"])) {
    $duzenle_id = intval($_GET["duzenle"]);
    $cek = mysqli_query($baglanti, "SELECT * FROM hizmetler WHERE id=$duzenle_id");
    $row = mysqli_fetch_assoc($cek);

    $duzenle_baslik = $row["baslik"];
    $duzenle_aciklama = $row["aciklama"];
}


if ($_POST) {
    $baslik = mysqli_real_escape_string($baglanti, $_POST["baslik"]);
    $aciklama = mysqli_real_escape_string($baglanti, $_POST["aciklama"]);

    $ekle = mysqli_query($baglanti,
        "INSERT INTO hizmetler (baslik, aciklama)
         VALUES ('$baslik', '$aciklama')"
    );

    if ($ekle) {
        echo "Ürün eklendi";
    } else {
        echo "Hata: eklenemedi";
    }
}
?>


<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Ekle</title>
</head>
<body>

<h2>Hizmet Ekle</h2>

<form method="post">
    <input type="hidden" name="id" value="<?php echo $duzenle_id; ?>">

    <input type="text" name="baslik"
           value="<?php echo $duzenle_baslik; ?>"
           placeholder="Hizmet Başlığı"><br><br>

    <textarea name="aciklama"
              placeholder="Açıklama"><?php echo $duzenle_aciklama; ?></textarea><br><br>

    <button type="submit">
        <?php echo $duzenle_id ? "Güncelle" : "Ekle"; ?>
    </button>
</form>





<hr>

<h3>Eklenen Ürünler</h3>

<?php
$sonuc = mysqli_query($baglanti, "SELECT * FROM hizmetler ORDER BY id DESC");

while ($row = mysqli_fetch_assoc($sonuc)) {
    echo "<div style='border:1px solid #ccc; padding:10px; margin-bottom:10px'>";
    echo "<strong>" . htmlspecialchars($row['baslik']) . "</strong><br>";
    echo "<span>" . htmlspecialchars($row['aciklama']) . "</span>";
    echo "</div>";
}
?>
<?php
$liste = mysqli_query($baglanti, "SELECT * FROM hizmetler");

while ($row = mysqli_fetch_assoc($liste)) {
?>
    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
        <b><?php echo $row["baslik"]; ?></b><br>
        <?php echo $row["aciklama"]; ?><br><br>

        <a href="?duzenle=<?php echo $row["id"]; ?>">Güncelle</a> |
        <a href="?sil=<?php echo $row["id"]; ?>"
           onclick="return confirm('Silmek istiyor musun?')">
           Sil
        </a>
    </div>
<?php
}
?>


</body>
</html>








