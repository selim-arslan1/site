<?php
include("includes/baglan.php");
include("includes/header.php");
?>

<section style="display:flex; align-items:center; justify-content:space-between; padding:60px 40px;">
 
 <!-- SOL FOTOĞRAF -->
 <img src="/DigitMarketing-Starter/assets/images/web2.png" style="width:250px; height:auto;">

 <!-- ANA YAZI -->
 <div style="text-align:center; padding:60px 20px; flex:1;">
    <h1 style="font-size:42px; color:#000080; margin-bottom:10px; letter: spacing 10px;">
            TEKNOLOJİ <br>
              BURADA
    </h1>

    <p style="font-size:20px; color:DCDCDC; letter: spacing 10px;">
        Bize güvenen binlerce kullanıcıyla birlikte <br>
         en yeni en güvenli ve en üst kaltedeki <br>
          teknolojik ütünleri anında keşfedin <br>
    </p>
 </div>

 <!-- SAĞ FOTOĞRAF -->
 <img src="/DigitMarketing-Starter/assets/images/web3.png" style="width:250px; height:auto;">

</section>



<section id="urunler"> <!-- ÜRÜNLER BÖLÜMÜ -->
    <h2>Ürünlerimiz</h2>

    <?php
    $sorgu = mysqli_query($baglanti, "SELECT * FROM hizmetler");

    while($satir = mysqli_fetch_assoc($sorgu)) {
        echo "<div style='border:1px solid #ccc; padding:15px; margin-bottom:10px'>";
        echo "<h3>".$satir['baslik']."</h3>";
        echo "<p>".$satir['aciklama']."</p>";
        echo "</div>";
    }
    ?>
</section>
<img src="/DigitMarketing-Starter/assets/images/urunler.png" style="width:1500px; height:500px;">
 
<section id="iletisim"> <!-- iletişim BÖLÜMÜ -->
    <h2>İletişim</h2>
    <p>Email: tek.firma@gmail.com</p>
    <p>Telefon: 0500 000 00 00</p>
</section>

<?php include("includes/footer.php"); ?>