<?php

// E-Mail Jobs
$aConfig['MODULE'][$aConfig['MVC_MODULE_PRIMARY_NAME']]['queue']['worker'] += [

    // Job              Worker
    'Email::new'    => '\Email\Model\Worker\EmailNew'
];