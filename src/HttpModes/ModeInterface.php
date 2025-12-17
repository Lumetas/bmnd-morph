<?php
namespace BMND\Morph\HttpModes;
interface ModeInterface
{
	/* public function __construct(private $backloadPath, private $themesPath); */
	public function run();
	public function getBaseUrl(): string;
	public function getUrlSeperator(): string;
}
