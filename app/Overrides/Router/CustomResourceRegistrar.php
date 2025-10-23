<?php

namespace App\Overrides\Router;

use Illuminate\Routing\ResourceRegistrar;
use Illuminate\Routing\Router;

class CustomResourceRegistrar extends ResourceRegistrar
{
    public function __construct(Router $router)
    {
        parent::__construct($router);
        $this->resourceDefaults = array_merge($this->resourceDefaults, ['export', 'import', 'activate', 'deactivate']);
    }

    protected function addResourceExport($name, $base, $controller, $options)
    {
        $uri = $this->getResourceUri($name) . '/export';

        unset($options['missing']);

        $action = $this->getResourceAction($name, $controller, 'export', $options);

        return $this->router->post($uri, $action);
    }

    protected function addResourceImport($name, $base, $controller, $options)
    {
        $uri = $this->getResourceUri($name) . '/import';

        unset($options['missing']);

        $action = $this->getResourceAction($name, $controller, 'import', $options);

        return $this->router->post($uri, $action);
    }

    protected function addResourceActivate($name, $base, $controller, $options)
    {
        $name = $this->getShallowName($name, $options);

        $uri = $this->getResourceUri($name).'/{'.$base.'}/activate';

        $action = $this->getResourceAction($name, $controller, 'activate', $options);

        return $this->router->match(['PUT', 'PATCH'], $uri, $action);
    }

    protected function addResourceDeactivate($name, $base, $controller, $options)
    {
        $name = $this->getShallowName($name, $options);

        $uri = $this->getResourceUri($name).'/{'.$base.'}/deactivate';

        $action = $this->getResourceAction($name, $controller, 'deactivate', $options);

        return $this->router->match(['PUT', 'PATCH'], $uri, $action);
    }

}
