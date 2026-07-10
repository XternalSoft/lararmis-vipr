<?php

namespace Xternalsoft\LararmisVipr\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Xternalsoft\LararmisVipr\Resources\AssetResource assets()
 * @method static \Xternalsoft\LararmisVipr\Resources\UserResource users()
 * @method static \Xternalsoft\LararmisVipr\Resources\ReportResource reports()
 * @method static \Xternalsoft\LararmisVipr\Resources\JobResource jobs()
 * @method static \Xternalsoft\LararmisVipr\Resources\AuthResource auth()
 * @method static \Xternalsoft\LararmisVipr\Connectors\LararmisViprConnector connector()
 *
 * @see \Xternalsoft\LararmisVipr\LararmisVipr
 */
class LararmisVipr extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Xternalsoft\LararmisVipr\LararmisVipr::class;
    }
}
