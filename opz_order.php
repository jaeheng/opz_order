<?php
/*
Plugin Name: 订单管理
Version: 1.0.0
Plugin URL: https://www.emlog.net/plugin/detail/998
Description: 对emlog自带的order表进行增删改查管理。支持pro2.4.2+
Author: 子恒博客
Author URL: https://www.emlog.net/profiles/5687504e
*/

!defined('EMLOG_ROOT') && exit('access denied!');

function opz_order_menu()
{
    $active = (isset($_GET['plugin']) && $_GET['plugin'] == 'opz_order') ? 'active' : '';
    echo '<li class="nav-item ' . $active . '"><a class="nav-link" href="./plugin.php?plugin=opz_order"><i class="fa fa-shopping-cart"></i> 订单管理</a></li>';
}

addAction('adm_menu', 'opz_order_menu');
