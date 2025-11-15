<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/admin/paymentFilter' => [[['_route' => 'paymentFilter', '_controller' => 'App\\Controller\\Admin\\AdminPaymentFilterController::index'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/filterDate' => [[['_route' => 'filterDate', '_controller' => 'App\\Controller\\Admin\\AdminPaymentFilterController::filterDatePay'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/filter' => [[['_route' => 'filter', '_controller' => 'App\\Controller\\CalendarController::filterPrice'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/activity' => [[['_route' => 'app_activitie_index', '_controller' => 'App\\Controller\\ActivitieController::index'], null, null, null, false, false, null]],
        '/admin/activity' => [[['_route' => 'app_admin_activitie_index', '_controller' => 'App\\Controller\\Admin\\AdminActivitieController::index'], null, ['GET' => 0], null, true, false, null]],
        '/admin/agenda' => [[['_route' => 'app_admin_agenda', '_controller' => 'App\\Controller\\Admin\\AdminAgendaController::index'], null, null, null, false, false, null]],
        '/admin/createCalendarChoose' => [[['_route' => 'app_admin_formChooseCalendar', '_controller' => 'App\\Controller\\Admin\\AdminCalendarController::chooseLocationForm'], null, null, null, false, false, null]],
        '/admin/category' => [[['_route' => 'app_admin_category_index', '_controller' => 'App\\Controller\\Admin\\AdminCategoryController::index'], null, ['GET' => 0], null, false, false, null]],
        '/categoryimages' => [[['_route' => 'app_admin_category_image', '_controller' => 'App\\Controller\\Admin\\AdminCategoryController::catImage'], null, ['GET' => 0], null, false, false, null]],
        '/admin/category/new' => [[['_route' => 'app_admin_category_new', '_controller' => 'App\\Controller\\Admin\\AdminCategoryController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/admin/categorysetting' => [[['_route' => 'app_admin_category_setting_index', '_controller' => 'App\\Controller\\Admin\\AdminCategorySettingController::index'], null, ['GET' => 0], null, true, false, null]],
        '/admin/categorysetting/new' => [[['_route' => 'app_admin_category_setting_new', '_controller' => 'App\\Controller\\Admin\\AdminCategorySettingController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/admin/modeEmploi' => [[['_route' => 'app_admin_mode_emploi', '_controller' => 'App\\Controller\\Admin\\AdminModeEmploiController::index'], null, null, null, false, false, null]],
        '/admin/payment' => [[['_route' => 'app_admin_payment', '_controller' => 'App\\Controller\\Admin\\AdminPaymentController::index'], null, null, null, false, false, null]],
        '/admin/staff' => [[['_route' => 'admin_staff_index', '_controller' => 'App\\Controller\\Admin\\AdminStaffController::index'], null, ['GET' => 0], null, true, false, null]],
        '/admin/staff/new' => [[['_route' => 'admin_staff_new', '_controller' => 'App\\Controller\\Admin\\AdminStaffController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/admin/staffschedule' => [[['_route' => 'app_admin_staff_schedule_index', '_controller' => 'App\\Controller\\Admin\\AdminStaffScheduleController::index'], null, ['GET' => 0], null, true, false, null]],
        '/admin/tides' => [[['_route' => 'tides', '_controller' => 'App\\Controller\\Admin\\AdminTideController::index'], null, null, null, false, false, null]],
        '/admin/typeofpayment' => [[['_route' => 'app_admin_typeofpayment_index', '_controller' => 'App\\Controller\\Admin\\AdminTypeOfPaymentController::index'], null, null, null, false, false, null]],
        '/admin/typeofpayment/new' => [[['_route' => 'app_admin_typeofpayment_new', '_controller' => 'App\\Controller\\Admin\\AdminTypeOfPaymentController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/admin/user' => [[['_route' => 'admin_user_index', '_controller' => 'App\\Controller\\Admin\\AdminUserController::index'], null, ['GET' => 0], null, false, false, null]],
        '/admin/user/new' => [[['_route' => 'admin_user_new', '_controller' => 'App\\Controller\\Admin\\AdminUserController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/admin/usershow' => [[['_route' => 'app_showusers', '_controller' => 'App\\Controller\\Admin\\AdminUserShowController::index'], null, ['GET' => 0], null, false, false, null]],
        '/admin/purchaseitem' => [[['_route' => 'app_purchase_item', '_controller' => 'App\\Controller\\Admin\\PurchaseItem\\PurchaseItemController::index'], null, null, null, false, false, null]],
        '/agenda' => [[['_route' => 'app_agenda', '_controller' => 'App\\Controller\\AgendaController::index'], null, null, null, false, false, null]],
        '/cart' => [[['_route' => 'cart_index', '_controller' => 'App\\Controller\\CartController::index'], null, null, null, false, false, null]],
        '/cart/deleteAll' => [[['_route' => 'cart_delete_all', '_controller' => 'App\\Controller\\CartController::deleteAll'], null, null, null, false, false, null]],
        '/contact' => [[['_route' => 'app_contact_form', '_controller' => 'App\\Controller\\ContactController::contactForm'], null, null, null, false, false, null]],
        '/' => [[['_route' => 'app_home', '_controller' => 'App\\Controller\\HomeController::index'], null, null, null, false, false, null]],
        '/presentation' => [[['_route' => 'app_presentation', '_controller' => 'App\\Controller\\HomeController::presentation'], null, null, null, false, false, null]],
        '/modeEmploi' => [[['_route' => 'app_mode_emploi', '_controller' => 'App\\Controller\\ModeEmploiController::index'], null, null, null, false, false, null]],
        '/payment' => [[['_route' => 'app_payment', '_controller' => 'App\\Controller\\PaymentController::index'], null, null, null, false, false, null]],
        '/purchase/confirm' => [[['_route' => 'app_purchase_confirm', '_controller' => 'App\\Controller\\Purchase\\PurchaseConfirmationController::confirm'], null, null, null, false, false, null]],
        '/purchase' => [[['_route' => 'app_purchase', '_controller' => 'App\\Controller\\Purchase\\PurchaseListController::index'], null, null, null, false, false, null]],
        '/register' => [[['_route' => 'app_registration', '_controller' => 'App\\Controller\\RegistrationController::register'], null, null, null, false, false, null]],
        '/login' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
        '/forgot-mdp' => [[['_route' => 'forgotten_password', '_controller' => 'App\\Controller\\SecurityController::forgottenPassword'], null, null, null, false, false, null]],
        '/consultez-vos-mails' => [[['_route' => 'app_consultez-vos-mails', '_controller' => 'App\\Controller\\SecurityController::index'], null, null, null, false, false, null]],
        '/access-denied' => [[['_route' => 'access_denied', '_controller' => 'App\\Controller\\SecurityController::accessDenied'], null, null, null, false, false, null]],
        '/admin/ScheduleStaffSetting' => [[['_route' => 'app_admin_ScheduleStaff_setting', '_controller' => 'App\\Controller\\StaffScheduleSettingController::index'], null, null, null, false, false, null]],
        '/admin/ScheduleStaffSettingNew' => [[['_route' => 'app_admin_scheduleStaffs_setting_new', '_controller' => 'App\\Controller\\StaffScheduleSettingController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/_profiler' => [[['_route' => '_profiler_home', '_controller' => 'web_profiler.controller.profiler::homeAction'], null, null, null, true, false, null]],
        '/_profiler/search' => [[['_route' => '_profiler_search', '_controller' => 'web_profiler.controller.profiler::searchAction'], null, null, null, false, false, null]],
        '/_profiler/search_bar' => [[['_route' => '_profiler_search_bar', '_controller' => 'web_profiler.controller.profiler::searchBarAction'], null, null, null, false, false, null]],
        '/_profiler/phpinfo' => [[['_route' => '_profiler_phpinfo', '_controller' => 'web_profiler.controller.profiler::phpinfoAction'], null, null, null, false, false, null]],
        '/_profiler/open' => [[['_route' => '_profiler_open_file', '_controller' => 'web_profiler.controller.profiler::openAction'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/a(?'
                    .'|dmin/(?'
                        .'|([^/]++)/edit(?'
                            .'|(*:36)'
                            .'|staffschedule(*:56)'
                        .')'
                        .'|a(?'
                            .'|ctivity/([^/]++)(?'
                                .'|(*:87)'
                                .'|/edit(*:99)'
                                .'|(*:106)'
                            .')'
                            .'|gendadetail/([^/]++)(*:135)'
                            .'|llPayments/([^/]++)(*:162)'
                        .')'
                        .'|ca(?'
                            .'|lendar(?'
                                .'|adduser(?'
                                    .'|/([^/]++)(*:204)'
                                    .'|quantity/([^/]++)/([^/]++)(*:238)'
                                .')'
                                .'|/(?'
                                    .'|new/([^/]++)(*:263)'
                                    .'|([^/]++)(*:279)'
                                .')'
                                .'|delete/([^/]++)(*:303)'
                                .'|showlienpaiement/([^/]++)/([^/]++)(*:345)'
                            .')'
                            .'|tegory(?'
                                .'|/([^/]++)(?'
                                    .'|(*:375)'
                                    .'|/edit(*:388)'
                                    .'|(*:396)'
                                .')'
                                .'|setting/([^/]++)(?'
                                    .'|(*:424)'
                                    .'|/edit(*:437)'
                                    .'|(*:445)'
                                .')'
                            .')'
                        .')'
                        .'|edit/([^/]++)/([^/]++)(*:478)'
                        .'|p(?'
                            .'|urchase(?'
                                .'|item(?'
                                    .'|/(?'
                                        .'|([^/]++)(?'
                                            .'|/(?'
                                                .'|([^/]++)/add_payment_solde(*:552)'
                                                .'|add_payment(*:571)'
                                            .')'
                                            .'|(*:580)'
                                        .')'
                                        .'|update/([^/]++)(*:604)'
                                    .')'
                                    .'|delete/([^/]++)(*:628)'
                                .')'
                                .'|/user/([^/]++)(?'
                                    .'|(*:654)'
                                    .'|/([^/]++)(*:671)'
                                .')'
                            .')'
                            .'|ayment(?'
                                .'|s/([^/]++)(*:700)'
                                .'|Show/([^/]++)(*:721)'
                            .')'
                        .')'
                        .'|staff(?'
                            .'|/([^/]++)(?'
                                .'|(*:751)'
                                .'|/edit(*:764)'
                                .'|(*:772)'
                            .')'
                            .'|schedule/([^/]++)(?'
                                .'|(*:801)'
                                .'|/edit(*:814)'
                                .'|(*:822)'
                            .')'
                        .')'
                        .'|typeofpayment/([^/]++)(?'
                            .'|/edit(*:862)'
                            .'|(*:870)'
                        .')'
                        .'|user(?'
                            .'|/(?'
                                .'|([^/]++)(*:898)'
                                .'|delete/([^/]++)(*:921)'
                            .')'
                            .'|showall/([^/]++)(*:946)'
                            .'|idshowall(?'
                                .'|/([^/]++)/([^/]++)(*:984)'
                                .'|purchase/([^/]++)/([^/]++)(*:1018)'
                            .')'
                        .')'
                    .')'
                    .'|genda/([^/]++)(*:1044)'
                    .'|ctivitieshow/([^/]++)(*:1074)'
                .')'
                .'|/search(?'
                    .'|(?:/([^/]++))?(*:1108)'
                    .'|name(?:/([^/]++))?(*:1135)'
                    .'|phone(?:/([^/]++))?(*:1163)'
                .')'
                .'|/edit\\-purchaseitem\\-quantity/([^/]++)/([^/]++)(*:1220)'
                .'|/cart/(?'
                    .'|add/(\\d+)(*:1247)'
                    .'|de(?'
                        .'|lete/(\\d+)(*:1271)'
                        .'|crement/(\\d+)(*:1293)'
                    .')'
                .')'
                .'|/purchase/(?'
                    .'|pay(?'
                        .'|/([0-9]+)(*:1332)'
                        .'|lien/([0-9]+)/([0-9]+)(*:1363)'
                    .')'
                    .'|terminate(?'
                        .'|/([0-9]+)(*:1394)'
                        .'|lien/([0-9]+)(*:1416)'
                    .')'
                .')'
                .'|/forgot\\-mdp/([^/]++)(*:1448)'
                .'|/_(?'
                    .'|error/(\\d+)(?:\\.([^/]++))?(*:1488)'
                    .'|wdt/([^/]++)(*:1509)'
                    .'|profiler/([^/]++)(?'
                        .'|/(?'
                            .'|search/results(*:1556)'
                            .'|router(*:1571)'
                            .'|exception(?'
                                .'|(*:1592)'
                                .'|\\.css(*:1606)'
                            .')'
                        .')'
                        .'|(*:1617)'
                    .')'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        36 => [[['_route' => 'admin_activity_edit', '_controller' => 'App\\Controller\\Admin\\AdminCalendarController::activityEdit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        56 => [[['_route' => 'admin_staffschedule_edit', '_controller' => 'App\\Controller\\Admin\\AdminCalendarController::staffEdit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        87 => [[['_route' => 'app_admin_activitie_show', '_controller' => 'App\\Controller\\Admin\\AdminActivitieController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        99 => [[['_route' => 'app_admin_activitie_edit', '_controller' => 'App\\Controller\\Admin\\AdminActivitieController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        106 => [[['_route' => 'app_admin_activitie_delete', '_controller' => 'App\\Controller\\Admin\\AdminActivitieController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        135 => [[['_route' => 'admin_agenda_detail', '_controller' => 'App\\Controller\\Admin\\AdminAgendaDetailController::showUserCalendarPurchase'], ['activityId'], ['GET' => 0], null, false, true, null]],
        162 => [[['_route' => 'admin_allPayments_show', '_controller' => 'App\\Controller\\Admin\\AdminPaymentController::showAllPayments'], ['userId'], null, null, false, true, null]],
        204 => [[['_route' => 'admin_calendar_add_user', '_controller' => 'App\\Controller\\Admin\\AdminCalendarAddUserController::calendarAddUser'], ['activityId'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        238 => [[['_route' => 'admin_calendar_add_user_quantity', '_controller' => 'App\\Controller\\Admin\\AdminCalendarAddUserQuantityController::calendarAddUserQuantity'], ['activityId', 'newUserId'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        263 => [[['_route' => 'app_admin_calendar_new', '_controller' => 'App\\Controller\\Admin\\AdminCalendarController::new'], ['typeCalendar'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        279 => [[['_route' => 'app_admin_calendar_show', '_controller' => 'App\\Controller\\Admin\\AdminCalendarController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        303 => [[['_route' => 'admin_calendar_delete', '_controller' => 'App\\Controller\\Admin\\AdminCalendarController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        345 => [[['_route' => 'admin_calendar_show_lien_paiement', '_controller' => 'App\\Controller\\Admin\\AdminUserShowController::SendLienPayment'], ['purchaseItemId', 'userId'], null, null, false, true, null]],
        375 => [[['_route' => 'app_admin_category_show', '_controller' => 'App\\Controller\\Admin\\AdminCategoryController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        388 => [[['_route' => 'app_admin_category_edit', '_controller' => 'App\\Controller\\Admin\\AdminCategoryController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        396 => [[['_route' => 'app_admin_category_delete', '_controller' => 'App\\Controller\\Admin\\AdminCategoryController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        424 => [[['_route' => 'app_admin_category_setting_show', '_controller' => 'App\\Controller\\Admin\\AdminCategorySettingController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        437 => [[['_route' => 'app_admin_category_setting_edit', '_controller' => 'App\\Controller\\Admin\\AdminCategorySettingController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        445 => [[['_route' => 'app_admin_category_setting_delete', '_controller' => 'App\\Controller\\Admin\\AdminCategorySettingController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        478 => [[['_route' => 'admin_calendar_edit', '_controller' => 'App\\Controller\\Admin\\AdminCalendarController::edit'], ['id', 'typeCalendar'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        552 => [[['_route' => 'add_payment_solde', '_controller' => 'App\\Controller\\Admin\\AdminPaymentController::addPaymentSolde'], ['purchaseItemId', 'restToPay'], null, null, false, false, null]],
        571 => [[['_route' => 'add_payment', '_controller' => 'App\\Controller\\Admin\\AdminPaymentController::addPayment'], ['purchaseItemId'], null, null, false, false, null]],
        580 => [[['_route' => 'app_purchase_item_show', '_controller' => 'App\\Controller\\Admin\\PurchaseItem\\PurchaseItemController::show'], ['id'], null, null, false, true, null]],
        604 => [[['_route' => 'app_purchase_item_update', '_controller' => 'App\\Controller\\Admin\\PurchaseItem\\PurchaseItemController::update'], ['id'], null, null, false, true, null]],
        628 => [[['_route' => 'delete_purchaseitem', '_controller' => 'App\\Controller\\Admin\\PurchaseItem\\PurchaseItemController::delete'], ['id'], null, null, false, true, null]],
        654 => [[['_route' => 'admin_user_purchase', '_controller' => 'App\\Controller\\Admin\\AdminPurchaseUserController::index'], ['user'], ['GET' => 0], null, false, true, null]],
        671 => [[['_route' => 'admin_user_purchase_byActivity', '_controller' => 'App\\Controller\\Admin\\AdminPurchaseUserController::purchaseActivity'], ['id', 'activityId'], ['GET' => 0], null, false, true, null]],
        700 => [[['_route' => 'admin_payments_show', '_controller' => 'App\\Controller\\Admin\\AdminPaymentController::showPayments'], ['purchaseItemId'], null, null, false, true, null]],
        721 => [[['_route' => 'admin_paiement_show', '_controller' => 'App\\Controller\\Admin\\AdminPaymentFilterController::show'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        751 => [[['_route' => 'admin_staff_show', '_controller' => 'App\\Controller\\Admin\\AdminStaffController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        764 => [[['_route' => 'admin_staff_edit', '_controller' => 'App\\Controller\\Admin\\AdminStaffController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        772 => [[['_route' => 'admin_staff_delete', '_controller' => 'App\\Controller\\Admin\\AdminStaffController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        801 => [[['_route' => 'app_admin_staff_schedule_show', '_controller' => 'App\\Controller\\Admin\\AdminStaffScheduleController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        814 => [[['_route' => 'app_admin_staff_schedule_edit', '_controller' => 'App\\Controller\\Admin\\AdminStaffScheduleController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        822 => [[['_route' => 'app_admin_staff_schedule_delete', '_controller' => 'App\\Controller\\Admin\\AdminStaffScheduleController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        862 => [[['_route' => 'app_admin_typeofpayment_edit', '_controller' => 'App\\Controller\\Admin\\AdminTypeOfPaymentController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        870 => [[['_route' => 'app_admin_typeofpayment_delete', '_controller' => 'App\\Controller\\Admin\\AdminTypeOfPaymentController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        898 => [[['_route' => 'admin_user_show', '_controller' => 'App\\Controller\\Admin\\AdminUserController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        921 => [[['_route' => 'admin_user_delete', '_controller' => 'App\\Controller\\Admin\\AdminUserController::delete'], ['id'], ['GET' => 0], null, false, true, null]],
        946 => [[['_route' => 'all_user_show', '_controller' => 'App\\Controller\\Admin\\AdminUserShowController::showUser'], ['fullName'], null, null, false, true, null]],
        984 => [[['_route' => 'all_userid_show', '_controller' => 'App\\Controller\\Admin\\AdminUserShowController::showUserId'], ['id', 'activityId'], null, null, false, true, null]],
        1018 => [[['_route' => 'all_userid_show_all', '_controller' => 'App\\Controller\\Admin\\AdminUserShowController::showUserAllId'], ['id', 'activityId'], null, null, false, true, null]],
        1044 => [[['_route' => 'app_agenda_by_category', '_controller' => 'App\\Controller\\AgendaByCategoryController::renderAgendaByCategory'], ['categoryTitle'], null, null, false, true, null]],
        1074 => [[['_route' => 'app_activitie_show', '_controller' => 'App\\Controller\\ActivitieController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1108 => [[['_route' => 'user_search', 'searchItem' => null, '_controller' => 'App\\Controller\\Admin\\AdminUserController::searchUser'], ['searchItem'], null, null, false, true, null]],
        1135 => [[['_route' => 'user_searchname', 'searchItemName' => null, '_controller' => 'App\\Controller\\Admin\\AdminUserController::searchUserName'], ['searchItemName'], null, null, false, true, null]],
        1163 => [[['_route' => 'user_searchphone', 'phone' => null, '_controller' => 'App\\Controller\\Admin\\AdminUserController::searchByPhone'], ['phone'], null, null, false, true, null]],
        1220 => [[['_route' => 'edit_purchase_item_quantity', '_controller' => 'App\\Controller\\Admin\\PurchaseItem\\PurchaseItemController::editPurchaseItem'], ['id', 'activityId'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        1247 => [[['_route' => 'cart_add', '_controller' => 'App\\Controller\\CartController::add'], ['id'], null, null, false, true, null]],
        1271 => [[['_route' => 'cart_delete', '_controller' => 'App\\Controller\\CartController::delete'], ['id'], null, null, false, true, null]],
        1293 => [[['_route' => 'cart_decrement', '_controller' => 'App\\Controller\\CartController::decrement'], ['id'], null, null, false, true, null]],
        1332 => [[['_route' => 'purchase_payment_form', '_controller' => 'App\\Controller\\Purchase\\PurchasePaymentController::showCardForm'], ['id'], null, null, false, true, null]],
        1363 => [[['_route' => 'purchase_payment_form_lien', '_controller' => 'App\\Controller\\Purchase\\PurchasePaymentController::showCardFormLien'], ['id', 'purchaseItemId'], null, null, false, true, null]],
        1394 => [[['_route' => 'purchase_payment_success', '_controller' => 'App\\Controller\\Purchase\\PurchasePaymentSuccessController::success'], ['id'], null, null, false, true, null]],
        1416 => [[['_route' => 'purchase_payment_success_lien', '_controller' => 'App\\Controller\\Purchase\\PurchasePaymentSuccessController::successLien'], ['id'], null, null, false, true, null]],
        1448 => [[['_route' => 'reset_pass', '_controller' => 'App\\Controller\\SecurityController::resetPass'], ['token'], null, null, false, true, null]],
        1488 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        1509 => [[['_route' => '_wdt', '_controller' => 'web_profiler.controller.profiler::toolbarAction'], ['token'], null, null, false, true, null]],
        1556 => [[['_route' => '_profiler_search_results', '_controller' => 'web_profiler.controller.profiler::searchResultsAction'], ['token'], null, null, false, false, null]],
        1571 => [[['_route' => '_profiler_router', '_controller' => 'web_profiler.controller.router::panelAction'], ['token'], null, null, false, false, null]],
        1592 => [[['_route' => '_profiler_exception', '_controller' => 'web_profiler.controller.exception_panel::body'], ['token'], null, null, false, false, null]],
        1606 => [[['_route' => '_profiler_exception_css', '_controller' => 'web_profiler.controller.exception_panel::stylesheet'], ['token'], null, null, false, false, null]],
        1617 => [
            [['_route' => '_profiler', '_controller' => 'web_profiler.controller.profiler::panelAction'], ['token'], null, null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
