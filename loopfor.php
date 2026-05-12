<?php
for ($i = 1; $i < 50; $i++) {
    
// Jika angka habis dibagi 3 dan 5, maka tampilkan "Upin dan Ipin Selamanya"
    if ($i % 3 == 0 && $i % 5 == 0) {
        echo "Upin dan Ipin Selamanya<br>";
    }
    // Jika angka habis dibagi 3, maka tampilkan "Ipin"
    elseif ($i % 3 == 0) {
        echo "Ipin<br>";
    }
    // Jika angka habis dibagi 5, maka tampilkan "Upin"
    elseif ($i % 5 == 0) {
        echo "Upin<br>";
    }
    // Jika angka tidak habis dibagi 3 atau 5, maka tampilkan angka tersebut
    else {
        echo "$i<br>";
    }
}
?>