<?php

function getMorphHtml() {
	$morph = \BMND\Morph\Morph::create();
	return $morph->getHtml();
}

