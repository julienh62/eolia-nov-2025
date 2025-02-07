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
        '/payment' => [[['_route' => 'app_payment', '_controller' => 'App\\Controller\\PaymentController::index'], null, null, null, false, false, null]],
        '/purchase/confirm' => [[['_route' => 'app_purchase_confirm', '_controller' => 'App\\Controller\\Purchase\\PurchaseConfirmationController::confirm'], null, null, null, false, false, null]],
        '/purchase' => [[['_route' => 'app_purchase', '_controller' => 'App\\Controller\\Purchase\\PurchaseListController::index'], null, null, null, false, false, null]],
        '/register' => [[['_route' => 'app_registration', '_controller' => 'App\\Controller\\RegistrationController::register'], null, null, null, false, false, null]],
        '/login' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
        '/forgot-mdp' => [[['_route' => 'forgotten_password', '_controller' => 'App\\Controller\\SecurityController::forgottenPassword'], null, null, null, false, false, null]],
        '/consultez-vos-mails' => [[['_route' => 'app_consultez-vos-mails', '_controller' => 'App\\Controller\\SecurityController::index'], null, null, null, false, false, null]],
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
                            .'|genda(?'
                                .'|detail/([^/]++)(*:138)'
                                .'|listtoprint/([^/]++)(*:166)'
                                .'|staffschedule/([^/]++)(*:196)'
                            .')'
                            .'|llPayments/([^/]++)(*:224)'
                        .')'
                        .'|ca(?'
                            .'|lendar(?'
                                .'|adduser(?'
                                    .'|/([^/]++)(*:266)'
                                    .'|quantity/([^/]++)/([^/]++)(*:300)'
                                .')'
                                .'|/(?'
                                    .'|new/([^/]++)(*:325)'
                                    .'|([^/]++)(*:341)'
                                .')'
                                .'|delete/([^/]++)(*:365)'
                                .'|showlienpaiement/([^/]++)/([^/]++)(*:407)'
                            .')'
                            .'|tegory(?'
                                .'|/([^/]++)(?'
                                    .'|(*:437)'
                                    .'|/edit(*:450)'
                                    .'|(*:458)'
                                .')'
                                .'|setting/([^/]++)(?'
                                    .'|(*:486)'
                                    .'|/edit(*:499)'
                                    .'|(*:507)'
                                .')'
                            .')'
                        .')'
                        .'|edit/([^/]++)/([^/]++)(*:540)'
                        .'|p(?'
                            .'|urchase(?'
                                .'|item(?'
                                    .'|/(?'
                                        .'|([^/]++)(?'
                                            .'|/add_payment(*:596)'
                                            .'|(*:604)'
                                        .')'
                                        .'|update/([^/]++)(*:628)'
                                    .')'
                                    .'|delete/([^/]++)(*:652)'
                                .')'
                                .'|/user/([^/]++)(*:675)'
                            .')'
                            .'|ayment(?'
                                .'|s/([^/]++)(*:703)'
                                .'|Show/([^/]++)(*:724)'
                            .')'
                        .')'
                        .'|staff(?'
                            .'|/([^/]++)(?'
                                .'|(*:754)'
                                .'|/edit(*:767)'
                                .'|(*:775)'
                            .')'
                            .'|schedule/([^/]++)(?'
                                .'|(*:804)'
                                .'|/edit(*:817)'
                                .'|(*:825)'
                            .')'
                        .')'
                        .'|typeofpayment/([^/]++)(?'
                            .'|/edit(*:865)'
                            .'|(*:873)'
                        .')'
                        .'|user(?'
                            .'|/(?'
                                .'|([^/]++)(*:901)'
                                .'|delete/([^/]++)(*:924)'
                            .')'
                            .'|showall/([^/]++)(*:949)'
                            .'|idshowall(?'
                                .'|/([^/]++)/([^/]++)(*:987)'
                                .'|purchase/([^/]++)/([^/]++)(*:1021)'
                            .')'
                        .')'
                    .')'
                    .'|genda/([^/]++)(*:1047)'
                    .'|ctivitieshow/([^/]++)(*:1077)'
                .')'
                .'|/search(?'
                    .'|(?:/([^/]++))?(*:1111)'
                    .'|name(?:/([^/]++))?(*:1138)'
                    .'|phone(?:/([^/]++))?(*:1166)'
                .')'
                .'|/edit\\-purchaseitem\\-quantity/([^/]++)/([^/]++)(*:1223)'
                .'|/cart/(?'
                    .'|add/(\\d+)(*:1250)'
                    .'|de(?'
                        .'|lete/(\\d+)(*:1274)'
                        .'|crement/(\\d+)(*:1296)'
                    .')'
                .')'
                .'|/purchase/(?'
                    .'|pay(?'
                        .'|/([0-9]+)(*:1335)'
                        .'|lien/([0-9]+)/([0-9]+)(*:1366)'
                    .')'
                    .'|terminate(?'
                        .'|/([0-9]+)(*:1397)'
                        .'|lien/([0-9]+)(*:1419)'
                    .')'
                .')'
                .'|/forgot\\-mdp/([^/]++)(*:1451)'
                .'|/_(?'
                    .'|error/(\\d+)(?:\\.([^/]++))?(*:1491)'
                    .'|wdt/([^/]++)(*:1512)'
                    .'|profiler/([^/]++)(?'
                        .'|/(?'
                            .'|search/results(*:1559)'
                            .'|router(*:1574)'
                            .'|exception(?'
                                .'|(*:1595)'
                                .'|\\.css(*:1609)'
                            .')'
                        .')'
                        .'|(*:1620)'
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
        138 => [[['_route' => 'admin_agenda_detail', '_controller' => 'App\\Controller\\Admin\\AdminAgendaDetailController::showusercalendarpurchase'], ['id'], ['GET' => 0], null, false, true, null]],
        166 => [[['_route' => 'admin_agenda_list_print', '_controller' => 'App\\Controller\\Admin\\AdminAgendaDetailController::calendarshowlistuserpurchase'], ['id'], ['GET' => 0], null, false, true, null]],
        196 => [[['_route' => 'admin_agenda_detail_staffschedule', '_controller' => 'App\\Controller\\Admin\\AdminAgendaDetailController::index'], ['id'], ['GET' => 0], null, false, true, null]],
        224 => [[['_route' => 'admin_allPayments_show', '_controller' => 'App\\Controller\\Admin\\AdminPaymentController::showAllPayments'], ['userId'], null, null, false, true, null]],
        266 => [[['_route' => 'admin_calendar_add_user', '_controller' => 'App\\Controller\\Admin\\AdminCalendarAddUserController::calendarAddUser'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        300 => [[['_route' => 'admin_calendar_add_user_quantity', '_controller' => 'App\\Controller\\Admin\\AdminCalendarAddUserQuantityController::calendarAddUserQuantity'], ['id', 'newUserId'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        325 => [[['_route' => 'app_admin_calendar_new', '_controller' => 'App\\Controller\\Admin\\AdminCalendarController::new'], ['typeCalendar'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        341 => [[['_route' => 'app_admin_calendar_show', '_controller' => 'App\\Controller\\Admin\\AdminCalendarController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        365 => [[['_route' => 'admin_calendar_delete', '_controller' => 'App\\Controller\\Admin\\AdminCalendarController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        407 => [[['_route' => 'admin_calendar_show_lien_paiement', '_controller' => 'App\\Controller\\Admin\\AdminUserShowController::SendLienPayment'], ['purchaseItemId', 'userId'], null, null, false, true, null]],
        437 => [[['_route' => 'app_admin_category_show', '_controller' => 'App\\Controller\\Admin\\AdminCategoryController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        450 => [[['_route' => 'app_admin_category_edit', '_controller' => 'App\\Controller\\Admin\\AdminCategoryController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        458 => [[['_route' => 'app_admin_category_delete', '_controller' => 'App\\Controller\\Admin\\AdminCategoryController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        486 => [[['_route' => 'app_admin_category_setting_show', '_controller' => 'App\\Controller\\Admin\\AdminCategorySettingController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        499 => [[['_route' => 'app_admin_category_setting_edit', '_controller' => 'App\\Controller\\Admin\\AdminCategorySettingController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        507 => [[['_route' => 'app_admin_category_setting_delete', '_controller' => 'App\\Controller\\Admin\\AdminCategorySettingController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        540 => [[['_route' => 'admin_calendar_edit', '_controller' => 'App\\Controller\\Admin\\AdminCalendarController::edit'], ['id', 'typeCalendar'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        596 => [[['_route' => 'add_payment', '_controller' => 'App\\Controller\\Admin\\AdminPaymentController::addPayment'], ['purchaseItemId'], null, null, false, false, null]],
        604 => [[['_route' => 'app_purchase_item_show', '_controller' => 'App\\Controller\\Admin\\PurchaseItem\\PurchaseItemController::show'], ['id'], null, null, false, true, null]],
        628 => [[['_route' => 'app_purchase_item_update', '_controller' => 'App\\Controller\\Admin\\PurchaseItem\\PurchaseItemController::update'], ['id'], null, null, false, true, null]],
        652 => [[['_route' => 'delete_purchaseitem', '_controller' => 'App\\Controller\\Admin\\PurchaseItem\\PurchaseItemController::delete'], ['id'], null, null, false, true, null]],
        675 => [[['_route' => 'admin_user_purchase', '_controller' => 'App\\Controller\\Admin\\AdminPurchaseUserController::index'], ['id'], ['GET' => 0], null, false, true, null]],
        703 => [[['_route' => 'admin_payments_show', '_controller' => 'App\\Controller\\Admin\\AdminPaymentController::showPayments'], ['purchaseItemId'], null, null, false, true, null]],
        724 => [[['_route' => 'admin_paiement_show', '_controller' => 'App\\Controller\\Admin\\AdminPaymentFilterController::show'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        754 => [[['_route' => 'admin_staff_show', '_controller' => 'App\\Controller\\Admin\\AdminStaffController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        767 => [[['_route' => 'admin_staff_edit', '_controller' => 'App\\Controller\\Admin\\AdminStaffController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        775 => [[['_route' => 'admin_staff_delete', '_controller' => 'App\\Controller\\Admin\\AdminStaffController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        804 => [[['_route' => 'app_admin_staff_schedule_show', '_controller' => 'App\\Controller\\Admin\\AdminStaffScheduleController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        817 => [[['_route' => 'app_admin_staff_schedule_edit', '_controller' => 'App\\Controller\\Admin\\AdminStaffScheduleController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        825 => [[['_route' => 'app_admin_staff_schedule_delete', '_controller' => 'App\\Controller\\Admin\\AdminStaffScheduleController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        865 => [[['_route' => 'app_admin_typeofpayment_edit', '_controller' => 'App\\Controller\\Admin\\AdminTypeOfPaymentController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        873 => [[['_route' => 'app_admin_typeofpayment_delete', '_controller' => 'App\\Controller\\Admin\\AdminTypeOfPaymentController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        901 => [[['_route' => 'admin_user_show', '_controller' => 'App\\Controller\\Admin\\AdminUserController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        924 => [[['_route' => 'admin_user_delete', '_controller' => 'App\\Controller\\Admin\\AdminUserController::delete'], ['id'], ['GET' => 0], null, false, true, null]],
        949 => [[['_route' => 'all_user_show', '_controller' => 'App\\Controller\\Admin\\AdminUserShowController::showUser'], ['fullName'], null, null, false, true, null]],
        987 => [[['_route' => 'all_userid_show', '_controller' => 'App\\Controller\\Admin\\AdminUserShowController::showUserId'], ['id', 'activityId'], null, null, false, true, null]],
        1021 => [[['_route' => 'all_userid_show_all', '_controller' => 'App\\Controller\\Admin\\AdminUserShowController::showUserAllId'], ['id', 'activityId'], null, null, false, true, null]],
        1047 => [[['_route' => 'app_agenda_by_category', '_controller' => 'App\\Controller\\AgendaByCategoryController::renderAgendaByCategory'], ['categoryTitle'], null, null, false, true, null]],
        1077 => [[['_route' => 'app_activitie_show', '_controller' => 'App\\Controller\\ActivitieController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1111 => [[['_route' => 'user_search', 'searchItem' => null, '_controller' => 'App\\Controller\\Admin\\AdminUserController::searchUser'], ['searchItem'], null, null, false, true, null]],
        1138 => [[['_route' => 'user_searchname', 'searchItemName' => null, '_controller' => 'App\\Controller\\Admin\\AdminUserController::searchUserName'], ['searchItemName'], null, null, false, true, null]],
        1166 => [[['_route' => 'user_searchphone', 'phone' => null, '_controller' => 'App\\Controller\\Admin\\AdminUserController::searchByPhone'], ['phone'], null, null, false, true, null]],
        1223 => [[['_route' => 'edit_purchase_item_quantity', '_controller' => 'App\\Controller\\Admin\\PurchaseItem\\PurchaseItemController::editPurchaseItem'], ['id', 'activityId'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        1250 => [[['_route' => 'cart_add', '_controller' => 'App\\Controller\\CartController::add'], ['id'], null, null, false, true, null]],
        1274 => [[['_route' => 'cart_delete', '_controller' => 'App\\Controller\\CartController::delete'], ['id'], null, null, false, true, null]],
        1296 => [[['_route' => 'cart_decrement', '_controller' => 'App\\Controller\\CartController::decrement'], ['id'], null, null, false, true, null]],
        1335 => [[['_route' => 'purchase_payment_form', '_controller' => 'App\\Controller\\Purchase\\PurchasePaymentController::showCardForm'], ['id'], null, null, false, true, null]],
        1366 => [[['_route' => 'purchase_payment_form_lien', '_controller' => 'App\\Controller\\Purchase\\PurchasePaymentController::showCardFormLien'], ['id', 'purchaseItemId'], null, null, false, true, null]],
        1397 => [[['_route' => 'purchase_payment_success', '_controller' => 'App\\Controller\\Purchase\\PurchasePaymentSuccessController::success'], ['id'], null, null, false, true, null]],
        1419 => [[['_route' => 'purchase_payment_success_lien', '_controller' => 'App\\Controller\\Purchase\\PurchasePaymentSuccessController::successLien'], ['id'], null, null, false, true, null]],
        1451 => [[['_route' => 'reset_pass', '_controller' => 'App\\Controller\\SecurityController::resetPass'], ['token'], null, null, false, true, null]],
        1491 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        1512 => [[['_route' => '_wdt', '_controller' => 'web_profiler.controller.profiler::toolbarAction'], ['token'], null, null, false, true, null]],
        1559 => [[['_route' => '_profiler_search_results', '_controller' => 'web_profiler.controller.profiler::searchResultsAction'], ['token'], null, null, false, false, null]],
        1574 => [[['_route' => '_profiler_router', '_controller' => 'web_profiler.controller.router::panelAction'], ['token'], null, null, false, false, null]],
        1595 => [[['_route' => '_profiler_exception', '_controller' => 'web_profiler.controller.exception_panel::body'], ['token'], null, null, false, false, null]],
        1609 => [[['_route' => '_profiler_exception_css', '_controller' => 'web_profiler.controller.exception_panel::stylesheet'], ['token'], null, null, false, false, null]],
        1620 => [
            [['_route' => '_profiler', '_controller' => 'web_profiler.controller.profiler::panelAction'], ['token'], null, null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
