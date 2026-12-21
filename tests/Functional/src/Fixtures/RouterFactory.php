<?php declare(strict_types = 1);

namespace Tests\Functional\Fixtures;

use Nette\Application\Routers\RouteList;

class RouterFactory
{

	public function create(): RouteList
	{
		$router = new RouteList();
		$router->addRoute('<presenter>[/<action>[/<id>]]', 'Homepage:default');

		return $router;
	}

}
