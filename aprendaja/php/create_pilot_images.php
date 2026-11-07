<?php
// Create whatsapp_intro.png - 1x1 pixel minimal PNG
$im = imagecreatetruecolor(1, 1);
$white = imagecolorallocate($im, 255, 255, 255);
imagefill($im, 0, 0, $white);
imagepng($im, 'C:\\xampp\\htdocs\\aprendaja\\img\\whatsapp_intro.png');
imagedestroy($im);
echo "whatsapp_intro.png criado: " . filesize('C:\\xampp\\htdocs\\aprendaja\\img\\whatsapp_intro.png') . " bytes\n";

// Create backup_whatsApp.png - 1x1 pixel minimal PNG
$im = imagecreatetruecolor(1, 1);
imagepng($im, 'C:\\xampp\\htdocs\\aprendaja\\img\\backup_whatsApp.png');
imagedestroy($im);
echo "backup_whatsApp.png criado: " . filesize('C:\\xampp\\htdocs\\aprendaja\\img\\backup_whatsApp.png') . " bytes\n";

echo "Ambos os arquivos de imagem foram criados com sucesso.\n";