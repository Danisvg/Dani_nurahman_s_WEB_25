<?php
$pattern = '/[0-9]+/';
$text = 'there are 123 apples.';

if(preg_match($pattern, $text, $matches)) {
    echo "cocokkan: " . $matches[0];
} else {
    echo "Teks tidak mengandung angka.";
}
echo"<br/>";
?>

<?php
$pattern = '/[apple]/';
$replacement =  'banana';
$text = 'I like apple pie.';
$newText = preg_replace($pattern, $replacement, $text);
echo $newText;
echo"<br/>";
?>

<?php
$pattern = '/go*d/';
$text = 'god id good.';
if(preg_match($pattern, $text, $matches)) {
    echo "cocokkan: " . $matches[0];
} else {
    echo "Teks tidak mengandung pola yang dicari.";
}
echo"<br/>";
?>

<?php
$pattern = '/go?d/';
$text = 'god is good.';

if (preg_match($pattern, $text, $matches)) {
    echo "Cocokkan: " . $matches[0];
} else {
    echo "Teks tidak mengandung pola yang dicari.";
}
echo "<br/>";
?>

<?php
$pattern = '/go{1,2}d/'; 
$text = 'god is good.';

if (preg_match($pattern, $text, $matches)) {
    echo "Cocokkan: " . $matches[0];
} else {
    echo "Teks tidak mengandung pola yang dicari.";
}
echo "<br/>";
?>

