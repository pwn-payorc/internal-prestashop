<?php

use Symfony\Component\Translation\MessageCatalogue;

$catalogue = new MessageCatalogue('en_IN', array (
));

$catalogueEn_001 = new MessageCatalogue('en_001', array (
));
$catalogue->addFallbackCatalogue($catalogueEn_001);
$catalogueEn = new MessageCatalogue('en', array (
));
$catalogueEn_001->addFallbackCatalogue($catalogueEn);

return $catalogue;
