<?php

use Respect\Validation\Factory;

Factory::setDefaultInstance(
    (new Factory())
        ->withTranslator('trans')
        ->withRuleNamespace('Respect\\Validation\\Rules')
        ->withRuleNamespace('app\\validator\\rule')
        ->withExceptionNamespace('app\\validator\\exception')
);