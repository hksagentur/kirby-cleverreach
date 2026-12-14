<?php

namespace Hks\CleverReach\Data;

enum AttributeType: string
{
    case Text = 'text';
    case Number = 'number';
    case Gender = 'gender';
    case Date = 'date';
}
