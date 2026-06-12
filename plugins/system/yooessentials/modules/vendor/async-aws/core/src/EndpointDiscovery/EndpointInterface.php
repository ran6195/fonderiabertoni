<?php

namespace ZOOlanders\YOOessentials\Vendor\AsyncAws\Core\EndpointDiscovery;

/** @internal */
interface EndpointInterface
{
    public function getAddress() : string;
    public function getCachePeriodInMinutes() : int;
}
