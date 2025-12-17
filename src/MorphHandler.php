<?php

namespace BMND\Morph;

use BMND\Morph\HttpModes\ModeFabric;
use BMND\Morph\HttpModes\ModeInterface;

class MorphHandler
{
	private ModeInterface $mode;
	private static $instance;
	public static function setup($viewsPath, $themesPath, $triggersPath, $mode = 'interception')
	{
		if (self::$instance === null) {
			self::$instance = new self($viewsPath, $themesPath, $triggersPath, $mode);
		}
		return self::$instance;
	}

	public function __construct(private $viewsPath, private $themesPath, private $triggersPath, $mode = 'interception')
	{
		$this->mode = ModeFabric::create($this->viewsPath, $this->themesPath, $triggersPath, $mode);
		Morph::create($this->viewsPath, $this->themesPath, $this->triggersPath, $this->mode);
		View::setup($this->viewsPath);
	}

	public function run()
	{
		$this->mode->run();
	}
}
