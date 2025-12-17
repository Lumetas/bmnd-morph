<?php

namespace BMND\Morph\HttpModes;

use BMND\Morph\MorphException;
use BMND\Morph\View;

class Interception implements ModeInterface
{
	public function __construct(private $backloadPath, private $themesPath, private $triggersPath)
	{
		if (str_ends_with($this->backloadPath, '/')) {
			$this->backloadPath = substr($backloadPath, 0, -1);
		}
		if (str_ends_with($this->themesPath, '/')) {
			$this->themesPath = substr($themesPath, 0, -1);
		}

		if (str_ends_with($this->triggersPath, '/')) {
			$this->triggersPath = substr($triggersPath, 0, -1);
		}
	}
	public function getBaseUrl(): string
	{
		return '/?__morph_handler_marker__=';
	}

	public function getUrlSeperator(): string
	{
		return '_';
	}

	public function run()
	{
		if (php_sapi_name() !== 'cli') {
			if (isset($_GET['__morph_handler_marker__'])) {
				if (str_starts_with($_GET['__morph_handler_marker__'], 'morph-component')) {
					$this->parseComponent();
				} else if (str_starts_with($_GET['__morph_handler_marker__'], 'morph-theme')) {
					$this->parseTheme();
				} else if (str_starts_with($_GET['__morph_handler_marker__'], 'morph-trigger')) {
					$this->parseTrigger();
				}
			}
		}
	}


	private function parseComponent()
	{
		$filename = explode($this->getUrlSeperator(), $_GET['__morph_handler_marker__']);
		$filename = end($filename);
		echo new View($filename, $_POST);
		exit(0);
	}

	private function parseTheme()
	{
		header('Content-Type: text/css');
		$filename = explode($this->getUrlSeperator(), $_GET['__morph_handler_marker__']);
		$filename = end($filename);
		echo file_get_contents("{$this->themesPath}/{$filename}.css");
		exit(0);
	}

	private function parseTrigger()
	{
		header('Content-Type: application/json');
		$action = explode($this->getUrlSeperator(), $_GET['__morph_handler_marker__']);
		$action = end($action);

		if (!file_exists("{$this->triggersPath}/{$action}.php")) {
			Throw new MorphException('Trigger not found');
		}

		$func = require("{$this->triggersPath}/{$action}.php");

		if (!is_callable($func)) {
			Throw new MorphException('Trigger is not callable');
		}

		echo json_encode($func($_POST));
		exit(0);
	}
}
