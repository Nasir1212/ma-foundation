<?php

function activeMenu($route)
{
    return request()->routeIs($route) ? 'active' : '';
}
