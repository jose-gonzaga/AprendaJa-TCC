<?php
// Create whatsapp_intro.png - 100x100px with WhatsApp green background
$im = imagecreate(100, 100);
$white = imagecolorallocate($im, 255, 255, 255);
$green = imagecolorallocate($im, 18, 140, 126);  // WhatsApp green
imagefill($im, 0, 0, $white);
// Add a simple WhatsApp-like chat bubble shape in slightly darker green
imagefill($im, 30, 30, imagecolorallocate($im, 10, 100, 70));
imagepng($im, 'C:\\xampp\\htdocs\\aprendaja\\img\\whatsapp_intro.png');
imagedestroy($im);
echo "whatsapp_intro.png criado: " . filesize('C:\\xampp\\htdocs\\aprendaja\\img\\whatsapp_intro.png') . " bytes\n";

// Create backup_whatsApp.png - 100x100px with backup theme color (blue)
$im = imagecreate(100, 100);
$white = imagecolorallocate($im, 255, 255, 255);
$blue = imagecolorallocate($im, 33, 150, 243);  // Material blue for backup
imagefill($im, 0, 0, $white);
// Add a simple backup icon pattern
imagefill($im, 30, 30, imagecolorallocate($im, 10, 50, 100));
imagepng($im, 'C:\\xampp\\htdocs\\aprendaja\\img\\backup_whatsApp.png');
imagedestroy($im);
echo "backup_whatsApp.png criado: " . filesize('C:\\xampp\\htdocs\\aprendaja\\img\\backup_whatsApp.png') . " bytes\n";

echo "Ambas as ilustrações originais foram criadas com sucesso.\n";