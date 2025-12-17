<?php

namespace BMND\Morph;

use BMND\Morph\HttpModes\ModeInterface;

class Morph
{
	private static ?self $instance = null;
	public static function create(string $componentsPath = 'app/views/', string $themesPath = 'app/themes/', string $triggersPath = 'app/triggers/', ?ModeInterface $mode = null)
	{
		if ($mode === null && self::$instance === null) {
			throw new MorphException('Mode is not specified');
		}
		if (self::$instance === null) {
			self::$instance = new self($componentsPath, $themesPath, $triggersPath, $mode);
		}
		return self::$instance;
	}

	public function __construct(private string $componentsPath, private string $themesPath, private string $triggersPath, private ModeInterface $mode) {}


	public function getHtml()
	{
		$baseUrl = $this->mode->getBaseUrl();
		$urlSeperator = $this->mode->getUrlSeperator();
		$html = '<script>';

		$html .= file_get_contents(__DIR__ . '/client/morph.js');
		$html .= "
				const Morph = new MorphInstance('{$baseUrl}', '{$urlSeperator}');
				function morph(name) {return Morph.morphs[name];}
				document.addEventListener('DOMContentLoaded', () => Morph.init());
		";
		$html .= file_get_contents(__DIR__ . '/client/morph-http.js');
		$html .= file_get_contents(__DIR__ . '/client/morph-triggers.js');
		$html .= file_get_contents(__DIR__ . '/client/ui.js');
		$html .= file_get_contents(__DIR__ . '/client/utils.js');

		$html .= "</script>";

		$html .= '<style>';
		$html .= file_get_contents(__DIR__ . '/client/morph.css');
		$html .= '</style>';


		return $html;
	}
}
