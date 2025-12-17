<?php
namespace BMND\Morph\HttpModes;
class ModeFabric
{
	private ModeInterface $mode;
	public static function create(string $backloadPath, string $themesPath, string $triggersPath, $mode = 'interception')
	{
		switch ($mode) {
			case 'interception':
				return new Interception($backloadPath, $themesPath, $triggersPath);
				break;
			default:
				return new Interception($backloadPath, $themesPath, $triggersPath);
		}
	}
}
