<?php

namespace Database\Seeders;

use Dcat\Admin\Models;
use Illuminate\Database\Seeder;
use DB;

class AdminTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // base tables
        Models\Menu::truncate();
        Models\Menu::insert(
            [
                [
                    "id" => 1,
                    "parent_id" => 0,
                    "order" => 1,
                    "title" => "Barang",
                    "icon" => "fa-cubes",
                    "uri" => "/",
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-18 03:38:38",
                    "updated_at" => "2025-08-19 02:57:45"
                ],
                [
                    "id" => 2,
                    "parent_id" => 0,
                    "order" => 14,
                    "title" => "Admin",
                    "icon" => "feather icon-settings",
                    "uri" => "",
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-18 03:38:38",
                    "updated_at" => "2025-08-19 02:54:54"
                ],
                [
                    "id" => 3,
                    "parent_id" => 2,
                    "order" => 15,
                    "title" => "Users",
                    "icon" => "",
                    "uri" => "auth/users",
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-18 03:38:38",
                    "updated_at" => "2025-08-19 02:54:54"
                ],
                [
                    "id" => 4,
                    "parent_id" => 2,
                    "order" => 16,
                    "title" => "Roles",
                    "icon" => "",
                    "uri" => "auth/roles",
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-18 03:38:38",
                    "updated_at" => "2025-08-19 02:54:54"
                ],
                [
                    "id" => 5,
                    "parent_id" => 2,
                    "order" => 17,
                    "title" => "Permission",
                    "icon" => "",
                    "uri" => "auth/permissions",
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-18 03:38:38",
                    "updated_at" => "2025-08-19 02:54:54"
                ],
                [
                    "id" => 6,
                    "parent_id" => 2,
                    "order" => 18,
                    "title" => "Menu",
                    "icon" => "",
                    "uri" => "auth/menu",
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-18 03:38:38",
                    "updated_at" => "2025-08-19 02:54:54"
                ],
                [
                    "id" => 7,
                    "parent_id" => 2,
                    "order" => 19,
                    "title" => "Extensions",
                    "icon" => "",
                    "uri" => "auth/extensions",
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-18 03:38:38",
                    "updated_at" => "2025-08-19 02:54:54"
                ],
                [
                    "id" => 8,
                    "parent_id" => 0,
                    "order" => 5,
                    "title" => "Karyawan",
                    "icon" => "fa-address-book-o",
                    "uri" => "/",
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-18 03:46:26",
                    "updated_at" => "2025-08-19 02:46:23"
                ],
                [
                    "id" => 9,
                    "parent_id" => 1,
                    "order" => 2,
                    "title" => "Barang",
                    "icon" => "fa-archive",
                    "uri" => "/barang",
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-18 03:48:07",
                    "updated_at" => "2025-08-19 02:46:23"
                ],
                [
                    "id" => 10,
                    "parent_id" => 1,
                    "order" => 3,
                    "title" => "Pembelian",
                    "icon" => "fa-shopping-basket",
                    "uri" => "/pembelian",
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-18 03:49:10",
                    "updated_at" => "2025-08-19 02:46:23"
                ],
                [
                    "id" => 11,
                    "parent_id" => 1,
                    "order" => 4,
                    "title" => "Penjualan",
                    "icon" => "fa-shopping-bag",
                    "uri" => "/penjualan",
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-18 03:49:54",
                    "updated_at" => "2025-08-19 02:46:23"
                ],
                [
                    "id" => 12,
                    "parent_id" => 8,
                    "order" => 6,
                    "title" => "Absen",
                    "icon" => "fa-address-card-o",
                    "uri" => NULL,
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-19 02:41:59",
                    "updated_at" => "2025-08-19 02:46:23"
                ],
                [
                    "id" => 13,
                    "parent_id" => 8,
                    "order" => 7,
                    "title" => "Gaji",
                    "icon" => "fa-money",
                    "uri" => NULL,
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-19 02:42:21",
                    "updated_at" => "2025-08-19 02:46:23"
                ],
                [
                    "id" => 14,
                    "parent_id" => 0,
                    "order" => 8,
                    "title" => "Pelanggan",
                    "icon" => "fa-group",
                    "uri" => NULL,
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-19 02:44:33",
                    "updated_at" => "2025-08-19 02:46:23"
                ],
                [
                    "id" => 15,
                    "parent_id" => 14,
                    "order" => 9,
                    "title" => "Identitas",
                    "icon" => "fa-address-book",
                    "uri" => "/pelanggan",
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-19 02:45:14",
                    "updated_at" => "2025-08-20 02:31:42"
                ],
                [
                    "id" => 16,
                    "parent_id" => 14,
                    "order" => 10,
                    "title" => "Buku Hutang",
                    "icon" => "fa-book",
                    "uri" => "/hutang",
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-19 02:45:36",
                    "updated_at" => "2025-08-20 04:20:26"
                ],
                [
                    "id" => 17,
                    "parent_id" => 0,
                    "order" => 11,
                    "title" => "Laporan",
                    "icon" => "fa-folder-open",
                    "uri" => NULL,
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-19 02:49:39",
                    "updated_at" => "2025-08-19 02:54:54"
                ],
                [
                    "id" => 18,
                    "parent_id" => 17,
                    "order" => 12,
                    "title" => "Pemasukan",
                    "icon" => "fa-download",
                    "uri" => NULL,
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-19 02:51:15",
                    "updated_at" => "2025-08-19 02:54:54"
                ],
                [
                    "id" => 19,
                    "parent_id" => 17,
                    "order" => 13,
                    "title" => "Pengeluaran",
                    "icon" => "fa-external-link",
                    "uri" => NULL,
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-19 02:53:01",
                    "updated_at" => "2025-08-19 02:54:54"
                ],
                [
                    "id" => 20,
                    "parent_id" => 14,
                    "order" => 20,
                    "title" => "Pembayaran",
                    "icon" => "fa-cc",
                    "uri" => "/pembayaran",
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-20 02:26:01",
                    "updated_at" => "2025-08-20 05:36:43"
                ],
                [
                    "id" => 21,
                    "parent_id" => 1,
                    "order" => 21,
                    "title" => "Fotocopy",
                    "icon" => "fa-calculator",
                    "uri" => "/fotocopy",
                    "extension" => "",
                    "show" => 1,
                    "created_at" => "2025-08-20 02:54:25",
                    "updated_at" => "2025-08-20 02:54:25"
                ]
            ]
        );

        Models\Permission::truncate();
        Models\Permission::insert(
            [
                [
                    "id" => 1,
                    "name" => "Auth management",
                    "slug" => "auth-management",
                    "http_method" => "",
                    "http_path" => "",
                    "order" => 1,
                    "parent_id" => 0,
                    "created_at" => "2025-08-18 03:38:38",
                    "updated_at" => NULL
                ],
                [
                    "id" => 2,
                    "name" => "Users",
                    "slug" => "users",
                    "http_method" => "",
                    "http_path" => "/auth/users*",
                    "order" => 2,
                    "parent_id" => 1,
                    "created_at" => "2025-08-18 03:38:38",
                    "updated_at" => NULL
                ],
                [
                    "id" => 3,
                    "name" => "Roles",
                    "slug" => "roles",
                    "http_method" => "",
                    "http_path" => "/auth/roles*",
                    "order" => 3,
                    "parent_id" => 1,
                    "created_at" => "2025-08-18 03:38:38",
                    "updated_at" => NULL
                ],
                [
                    "id" => 4,
                    "name" => "Permissions",
                    "slug" => "permissions",
                    "http_method" => "",
                    "http_path" => "/auth/permissions*",
                    "order" => 4,
                    "parent_id" => 1,
                    "created_at" => "2025-08-18 03:38:38",
                    "updated_at" => NULL
                ],
                [
                    "id" => 5,
                    "name" => "Menu",
                    "slug" => "menu",
                    "http_method" => "",
                    "http_path" => "/auth/menu*",
                    "order" => 5,
                    "parent_id" => 1,
                    "created_at" => "2025-08-18 03:38:38",
                    "updated_at" => NULL
                ],
                [
                    "id" => 6,
                    "name" => "Extension",
                    "slug" => "extension",
                    "http_method" => "",
                    "http_path" => "/auth/extensions*",
                    "order" => 6,
                    "parent_id" => 1,
                    "created_at" => "2025-08-18 03:38:38",
                    "updated_at" => NULL
                ]
            ]
        );

        Models\Role::truncate();
        Models\Role::insert(
            [
                [
                    "id" => 1,
                    "name" => "Administrator",
                    "slug" => "administrator",
                    "created_at" => "2025-08-18 03:38:38",
                    "updated_at" => "2025-08-18 03:38:39"
                ],
                [
                    "id" => 2,
                    "name" => "Karyawan",
                    "slug" => "karyawan",
                    "created_at" => "2025-08-18 03:48:30",
                    "updated_at" => "2025-08-18 03:48:30"
                ]
            ]
        );

        Models\Setting::truncate();
		Models\Setting::insert(
			[

            ]
		);

		Models\Extension::truncate();
		Models\Extension::insert(
			[

            ]
		);

		Models\ExtensionHistory::truncate();
		Models\ExtensionHistory::insert(
			[

            ]
		);

        // pivot tables
        DB::table('admin_permission_menu')->truncate();
		DB::table('admin_permission_menu')->insert(
			[

            ]
		);

        DB::table('admin_role_menu')->truncate();
        DB::table('admin_role_menu')->insert(
            [
                [
                    "role_id" => 1,
                    "menu_id" => 9,
                    "created_at" => "2025-08-18 03:48:07",
                    "updated_at" => "2025-08-18 03:48:07"
                ],
                [
                    "role_id" => 1,
                    "menu_id" => 10,
                    "created_at" => "2025-08-18 03:49:10",
                    "updated_at" => "2025-08-18 03:49:10"
                ],
                [
                    "role_id" => 1,
                    "menu_id" => 11,
                    "created_at" => "2025-08-18 03:49:54",
                    "updated_at" => "2025-08-18 03:49:54"
                ],
                [
                    "role_id" => 1,
                    "menu_id" => 12,
                    "created_at" => "2025-08-19 02:41:59",
                    "updated_at" => "2025-08-19 02:41:59"
                ],
                [
                    "role_id" => 1,
                    "menu_id" => 13,
                    "created_at" => "2025-08-19 02:42:21",
                    "updated_at" => "2025-08-19 02:42:21"
                ],
                [
                    "role_id" => 1,
                    "menu_id" => 14,
                    "created_at" => "2025-08-19 02:44:33",
                    "updated_at" => "2025-08-19 02:44:33"
                ],
                [
                    "role_id" => 1,
                    "menu_id" => 15,
                    "created_at" => "2025-08-19 02:45:14",
                    "updated_at" => "2025-08-19 02:45:14"
                ],
                [
                    "role_id" => 1,
                    "menu_id" => 16,
                    "created_at" => "2025-08-19 02:45:36",
                    "updated_at" => "2025-08-19 02:45:36"
                ],
                [
                    "role_id" => 1,
                    "menu_id" => 17,
                    "created_at" => "2025-08-19 02:49:39",
                    "updated_at" => "2025-08-19 02:49:39"
                ],
                [
                    "role_id" => 1,
                    "menu_id" => 18,
                    "created_at" => "2025-08-19 02:51:15",
                    "updated_at" => "2025-08-19 02:51:15"
                ],
                [
                    "role_id" => 1,
                    "menu_id" => 19,
                    "created_at" => "2025-08-19 02:53:01",
                    "updated_at" => "2025-08-19 02:53:01"
                ],
                [
                    "role_id" => 1,
                    "menu_id" => 20,
                    "created_at" => "2025-08-20 02:26:01",
                    "updated_at" => "2025-08-20 02:26:01"
                ],
                [
                    "role_id" => 1,
                    "menu_id" => 21,
                    "created_at" => "2025-08-20 02:54:25",
                    "updated_at" => "2025-08-20 02:54:25"
                ],
                [
                    "role_id" => 2,
                    "menu_id" => 11,
                    "created_at" => "2025-08-18 03:49:54",
                    "updated_at" => "2025-08-18 03:49:54"
                ],
                [
                    "role_id" => 2,
                    "menu_id" => 12,
                    "created_at" => "2025-08-19 02:41:59",
                    "updated_at" => "2025-08-19 02:41:59"
                ],
                [
                    "role_id" => 2,
                    "menu_id" => 21,
                    "created_at" => "2025-08-20 02:54:25",
                    "updated_at" => "2025-08-20 02:54:25"
                ]
            ]
        );

        DB::table('admin_role_permissions')->truncate();
        DB::table('admin_role_permissions')->insert(
            [

            ]
        );

        // finish
    }
}
