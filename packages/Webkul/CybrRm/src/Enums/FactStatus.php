<?php

namespace Webkul\CybrRm\Enums;

enum FactStatus: string
{
    case PROPOSED = 'proposed';
    case APPLIED = 'applied';
    case DISMISSED = 'dismissed';
    case SUPERSEDED = 'superseded';
}
