<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kalkulator</title>
<style>
    /* Reset dan font */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #89f7fe, #66a6ff);
        padding: 20px;
    }

    /* Form Kalkulator */
    form {
        background: #ffffffcc;
        backdrop-filter: blur(10px);
        padding: 30px 25px;
        border-radius: 25px;
        width: 300px;
        text-align: center;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        animation: fadeIn 0.6s ease forwards;
        transition: transform 0.3s ease;
    }
    form:hover {
        transform: translateY(-5px);
    }
    form h2 {
        color: #4a00e0;
        margin-bottom: 20px;
        font-size: 24px;
    }

    /* Input */
    input[type="text"] {
        width: 90%;
        padding: 12px 10px;
        margin: 10px 0;
        border-radius: 15px;
        border: 2px solid #a0c4ff;
        font-size: 16px;
        transition: all 0.3s ease;
    }
    input[type="text"]:focus {
        border-color: #4a00e0;
        box-shadow: 0 0 10px rgba(74,0,224,0.3);
        outline: none;
    }

    /* Radio */
    label {
        font-weight: 600;
        color: #4a00e0;
        margin: 0 5px;
    }
    input[type="radio"] {
        accent-color: #4a00e0;
        margin: 0 5px 10px 0;
    }

    /* Submit Button */
    input[type="submit"] {
        background: #4a00e0;
        color: #fff;
        border: none;
        padding: 12px 25px;
        margin-top: 15px;
        border-radius: 25px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        transition: 0.3s ease;
    }
    input[type="submit"]:hover {
        background: #6a00ff;
        transform: scale(1.05);
    }

    /* Popup */
    .popup {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        backdrop-filter: blur(3px);
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }
    .popup-content {
        background: #fff;
        padding: 25px 20px;
        border-radius: 20px;
        width: 240px;
        text-align: center;
        box-shadow: 0 12px 25px rgba(0,0,0,0.25);
        animation: popUp 0.4s ease forwards;
        position: relative;
    }
    .popup-content h2 {
        color: #4a00e0;
        margin-bottom: 12px;
        font-size: 20px;
    }
    .popup-content p {
        font-size: 24px;
        font-weight: 700;
        color: #333;
    }
    .close {
        position: absolute;
        top: 8px;
        right: 12px;
        font-size: 22px;
        font-weight: bold;
        color: #ff4d6d;
        cursor: pointer;
        transition: transform 0.2s ease;
    }
    .close:hover {
        transform: rotate(90deg);
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes popUp {
        from { transform: scale(0.7); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
</style>
</head>
<body>

<form method="GET">
    <h2>✨ Kalkulator ✨</h2>
    <input type="text" required name="angka1" placeholder="Angka pertama"><br>
    <input type="text" required name="angka2" placeholder="Angka kedua"><br>
    
    <label>+</label>
    <input type="radio" value="+" name="op">
    <label>-</label>
    <input type="radio" value="-" name="op">
    <label>*</label>
    <input type="radio" value="*" name="op">
    <label>/</label>
    <input type="radio" value="/" name="op"><br>
    
    <input type="submit" value="Hitung">
</form>

<?php
$hasil = null;

function hitung($a, $b, $op) {
    switch ($op) {
        case '+': return $a + $b;
        case '-': return $a - $b;
        case '*': return $a * $b;
        case '/': return ($b != 0) ? $a / $b : "Error: Tidak bisa dibagi 0";
        default: return "Operator tidak valid";
    }
}

if (isset($_GET['angka1'], $_GET['angka2'], $_GET['op'])) {
    $angka1 = (float) $_GET['angka1'];
    $angka2 = (float) $_GET['angka2'];
    $op = $_GET['op'];
    $hasil = hitung($angka1, $angka2, $op);
}
?>

<?php if ($hasil !== null): ?>
<div id="popup" class="popup" style="display:flex;">
  <div class="popup-content">
    <span class="close">&times;</span>
    <h2>Hasil Perhitungan</h2>
    <p><?php echo $hasil; ?></p>
  </div>
</div>
<script>
  // Tutup popup saat tombol close diklik
  document.querySelector(".close").onclick = function() {
    document.getElementById("popup").style.display = "none";
  }
  // Popup otomatis hilang setelah 3 detik
  setTimeout(function() {
    var popup = document.getElementById("popup");
    if (popup.style.display === "flex") {
      popup.style.display = "none";
    }
  }, 3000);
</script>
<?php endif; ?>

</body>
</html>
