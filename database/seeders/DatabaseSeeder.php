<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Client;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Tender;
use App\Models\TenderResponse;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create permissions
        $permissions = [
            'manage-products',
            'view-orders',
            'view-deliveries',
            'view-payments',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 2. Create roles
        $adminRole = Role::firstOrCreate(['name' => 'ADMIN']);
        $comptableRole = Role::firstOrCreate(['name' => 'COMPTABLE']);
        $superviseurRole = Role::firstOrCreate(['name' => 'SUPERVISEUR']);
        $prevendeurRole = Role::firstOrCreate(['name' => 'PREVENDEUR']);
        $livreurRole = Role::firstOrCreate(['name' => 'LIVREUR']);
        $retailerRole = Role::firstOrCreate(['name' => 'RETAILER']);
        $distributorRole = Role::firstOrCreate(['name' => 'DISTRIBUTOR']);
        $stockManagerRole = Role::firstOrCreate(['name' => 'STOCK_MANAGER']);
        $magasinierRole = Role::firstOrCreate(['name' => 'MAGASINIER']);
        $moyensGenerauxRole = Role::firstOrCreate(['name' => 'MOYENS_GENERAUX']);
        $regionalDirectorRole = Role::firstOrCreate(['name' => 'REGIONAL_DIRECTOR']);

        // Assign permissions
        $adminRole->syncPermissions($permissions);
        $comptableRole->syncPermissions(['view-orders', 'view-payments']);
        $superviseurRole->syncPermissions(['view-orders', 'view-deliveries']);
        $stockManagerRole->syncPermissions(['manage-products']);
        $magasinierRole->syncPermissions(['view-orders', 'view-deliveries']);
        $moyensGenerauxRole->syncPermissions(['view-orders']);
        $regionalDirectorRole->syncPermissions($permissions);

        // 3. Create Key Users and assign roles
        $admin = User::updateOrCreate(
            ['email' => 'admin@toururworld.com'],
            [
                'name' => 'Hafid Admin',
                'password' => bcrypt('password'),
                'phone' => '0555000000',
                'wilaya' => 'Alger',
                'is_active' => true,
            ]
        );
        $admin->syncRoles([$adminRole]);

        $comptable = User::updateOrCreate(
            ['email' => 'comptable@toururworld.com'],
            [
                'name' => 'Sara Comptable',
                'password' => bcrypt('password'),
                'phone' => '0555111111',
                'wilaya' => 'Alger',
                'is_active' => true,
            ]
        );
        $comptable->syncRoles([$comptableRole]);

        $supervisor = User::updateOrCreate(
            ['email' => 'superviseur@toururworld.com'],
            [
                'name' => 'Amine Superviseur',
                'password' => bcrypt('password'),
                'phone' => '0555222222',
                'wilaya' => 'Alger',
                'is_active' => true,
            ]
        );
        $supervisor->syncRoles([$superviseurRole]);

        // 4. Create Presellers (connected to Supervisor Amine)
        $presellerKarim = User::updateOrCreate(
            ['email' => 'preseller@toururworld.com'], // using exact email from demo login
            [
                'name' => 'Karim Benali',
                'password' => bcrypt('password'),
                'phone' => '0555333333',
                'wilaya' => 'Alger',
                'is_active' => true,
                'supervisor_id' => $supervisor->id,
            ]
        );
        $presellerKarim->syncRoles([$prevendeurRole]);

        $presellerYacine = User::updateOrCreate(
            ['email' => 'yacine@wassit.dz'],
            [
                'name' => 'Yacine Merad',
                'password' => bcrypt('password'),
                'phone' => '0555333334',
                'wilaya' => 'Blida',
                'is_active' => true,
                'supervisor_id' => $supervisor->id,
            ]
        );
        $presellerYacine->syncRoles([$prevendeurRole]);

        $presellerNassim = User::updateOrCreate(
            ['email' => 'nassim@wassit.dz'],
            [
                'name' => 'Nassim Aït',
                'password' => bcrypt('password'),
                'phone' => '0555333335',
                'wilaya' => 'Oran',
                'is_active' => true,
                'supervisor_id' => $supervisor->id,
            ]
        );
        $presellerNassim->syncRoles([$prevendeurRole]);

        // 5. Create B2B Distributors / Wholesalers (Suppliers)
        $brimcoDist = User::updateOrCreate(
            ['email' => 'brimco@toururworld.com'],
            [
                'name' => 'Brimco Boissons Spas',
                'password' => bcrypt('password'),
                'phone' => '021548812',
                'wilaya' => '16 - Alger',
                'is_active' => true,
            ]
        );
        $brimcoDist->syncRoles([$distributorRole]);

        $soummamDist = User::updateOrCreate(
            ['email' => 'soummam@toururworld.com'],
            [
                'name' => 'Générale Laitière Soummam',
                'password' => bcrypt('password'),
                'phone' => '034123456',
                'wilaya' => '06 - Béjaïa',
                'is_active' => true,
            ]
        );
        $soummamDist->syncRoles([$distributorRole]);

        $cevitalDist = User::updateOrCreate(
            ['email' => 'cevital@toururworld.com'],
            [
                'name' => 'Cevital Agro',
                'password' => bcrypt('password'),
                'phone' => '034218899',
                'wilaya' => '18 - Jijel',
                'is_active' => true,
            ]
        );
        $cevitalDist->syncRoles([$distributorRole]);

        // 6. Create Drivers (connected to Presellers or generic)
        $driverAhmed = User::updateOrCreate(
            ['email' => 'ahmed@wassit.dz'],
            [
                'name' => 'Ahmed Livreur',
                'password' => bcrypt('password'),
                'phone' => '0555444444',
                'wilaya' => 'Alger',
                'is_active' => true,
                'preseller_id' => $presellerKarim->id,
                'driver_status' => 'En route',
                'lat' => 36.752887,
                'lng' => 3.042048,
                'current_stop' => 'Superette El Amel',
                'last_seen' => Carbon::now()->subMinutes(1),
                'is_on_route' => true,
                'progress' => 60,
            ]
        );
        $driverAhmed->syncRoles([$livreurRole]);

        $driverSalim = User::updateOrCreate(
            ['email' => 'salim@wassit.dz'],
            [
                'name' => 'Salim Benali',
                'password' => bcrypt('password'),
                'phone' => '0555444445',
                'wilaya' => 'Blida',
                'is_active' => true,
                'preseller_id' => $presellerYacine->id,
                'driver_status' => 'Déviation',
                'lat' => 36.47004,
                'lng' => 2.8277,
                'current_stop' => 'Alimentation Générale',
                'last_seen' => Carbon::now()->subMinutes(3),
                'is_on_route' => false,
                'progress' => 33,
            ]
        );
        $driverSalim->syncRoles([$livreurRole]);

        $driverOmar = User::updateOrCreate(
            ['email' => 'omar@wassit.dz'],
            [
                'name' => 'Omar Toumi',
                'password' => bcrypt('password'),
                'phone' => '0555444446',
                'wilaya' => 'Alger',
                'is_active' => true,
                'driver_status' => 'En pause',
                'lat' => 36.7111,
                'lng' => 3.1843,
                'current_stop' => 'Aucune',
                'last_seen' => Carbon::now()->subMinutes(15),
                'is_on_route' => true,
                'progress' => 100,
            ]
        );
        $driverOmar->syncRoles([$livreurRole]);

        // 7. Seed Categories
        $catBoissons = Category::updateOrCreate(['name' => 'Boissons'], ['parent_id' => null]);
        $catJus = Category::updateOrCreate(['name' => 'Jus'], ['parent_id' => $catBoissons->id]);
        $catLaitiers = Category::updateOrCreate(['name' => 'Produits Laitiers'], ['parent_id' => null]);
        $catEpicerie = Category::updateOrCreate(['name' => 'Epicerie'], ['parent_id' => null]);

        // 8. Seed Products (assigned to our B2B Distributors)
        $pBoisson = Product::updateOrCreate(
            ['name' => 'Boisson Gazeuse Ifri 1.5L (Pack de 6)'],
            [
                'category_id' => $catBoissons->id,
                'supplier_id' => $brimcoDist->id,
                'description' => 'Eau de source gazeuse de table avec arômes naturels rafraîchissants.',
                'price' => 720.00,
                'unit' => 'Fardeau',
                'min_quantity' => 10,
                'stock' => 1500,
                'is_active' => true,
            ]
        );

        $pCoca = Product::updateOrCreate(
            ['name' => 'Coca-Cola Canette 33cl (Fardeau de 24)'],
            [
                'category_id' => $catBoissons->id,
                'supplier_id' => $brimcoDist->id,
                'description' => 'Boisson rafraîchissante Coca-Cola classique en canettes de 33cl.',
                'price' => 1560.00,
                'unit' => 'Fardeau',
                'min_quantity' => 2,
                'stock' => 120,
                'is_active' => true,
            ]
        );

        $pJus = Product::updateOrCreate(
            ['name' => 'Jus Ramy Orange 1L (Fardeau de 6)'],
            [
                'category_id' => $catJus->id,
                'supplier_id' => $brimcoDist->id,
                'description' => 'Jus de fruits frais Ramy orange, fardeau contenant 6 briques de 1L.',
                'price' => 540.00,
                'unit' => 'Fardeau',
                'min_quantity' => 5,
                'stock' => 190,
                'is_active' => true,
            ]
        );

        $pLait = Product::updateOrCreate(
            ['name' => 'Lait Entier Soummam 1L'],
            [
                'category_id' => $catLaitiers->id,
                'supplier_id' => $soummamDist->id,
                'description' => 'Lait entier pasteurisé frais de vache, bouteille de 1L.',
                'price' => 95.00,
                'unit' => 'Bouteilles',
                'min_quantity' => 24,
                'stock' => 800,
                'is_active' => true,
            ]
        );

        $pYaourt = Product::updateOrCreate(
            ['name' => 'Yaourt Nature Soummam (Pack de 16)'],
            [
                'category_id' => $catLaitiers->id,
                'supplier_id' => $soummamDist->id,
                'description' => 'Yaourt nature onctueux et crémeux, sans sucres ajoutés.',
                'price' => 360.00,
                'unit' => 'Packs',
                'min_quantity' => 5,
                'stock' => 300,
                'is_active' => true,
            ]
        );

        $pFarine = Product::updateOrCreate(
            ['name' => 'Farine Cevital 1kg (Fardeau de 10)'],
            [
                'category_id' => $catEpicerie->id,
                'supplier_id' => $cevitalDist->id,
                'description' => 'Farine de blé supérieure tamisée pour toutes préparations boulangères.',
                'price' => 800.00,
                'unit' => 'Fardeaux',
                'min_quantity' => 4,
                'stock' => 2000,
                'is_active' => true,
            ]
        );

        $pHuile = Product::updateOrCreate(
            ['name' => 'Huile de Tournesol Elio 5L'],
            [
                'category_id' => $catEpicerie->id,
                'supplier_id' => $cevitalDist->id,
                'description' => 'Huile de table pure raffinée 100% tournesol sans cholestérol.',
                'price' => 650.00,
                'unit' => 'Bidons',
                'min_quantity' => 5,
                'stock' => 120,
                'is_active' => true,
            ]
        );

        // 9. Seed Clients
        $clientAmel = Client::updateOrCreate(
            ['name' => 'Superette El Amel'],
            [
                'phone' => '0555990011',
                'address' => '12 Rue Didouche Mourad, Alger',
                'wilaya' => '16 - Alger',
                'overdue_balance' => 250000.00,
            ]
        );

        $clientPlus = Client::updateOrCreate(
            ['name' => 'Grossiste Plus'],
            [
                'phone' => '0555990022',
                'address' => 'Zone Industrielle, Blida',
                'wilaya' => '09 - Blida',
                'overdue_balance' => 400000.00,
            ]
        );

        $clientAlimentation = Client::updateOrCreate(
            ['name' => 'Alimentation Générale'],
            [
                'phone' => '0555990033',
                'address' => 'Rue de l\'Indépendance, Oran',
                'wilaya' => '31 - Oran',
                'overdue_balance' => 0.00,
            ]
        );

        $clientNassim = Client::updateOrCreate(
            ['name' => 'Boutique Nassim'],
            [
                'phone' => '0555990044',
                'address' => 'Place des Martyrs, Alger',
                'wilaya' => '16 - Alger',
                'overdue_balance' => 0.00,
            ]
        );

        // 10. Seed B2B Retailer Users and link to clients
        $retailerUser = User::updateOrCreate(
            ['email' => 'retailer@toururworld.com'], // main demo retailer login
            [
                'name' => 'Sara El Amel',
                'password' => bcrypt('password'),
                'phone' => '0555990011',
                'wilaya' => '16 - Alger',
                'is_active' => true,
                'client_id' => $clientAmel->id,
            ]
        );
        $retailerUser->syncRoles([$retailerRole]);

        $clientAmel->update([
            'rc_number' => '16/00-1234567B19',
            'preseller_id' => $presellerKarim->id
        ]);
        
        $clientPlus->update([
            'rc_number' => '16/00-9876543B19',
            'preseller_id' => $presellerYacine->id
        ]);
        
        $clientAlimentation->update([
            'rc_number' => '31/00-1112223B19',
            'preseller_id' => $presellerNassim->id
        ]);
        
        $clientNassim->update([
            'rc_number' => '16/00-4445556B19',
            'preseller_id' => $presellerKarim->id
        ]);

        // 11. Seed Orders & Items
        // ORD-001 (Superette El Amel, taken by Karim, delivered by Ahmed, amount 150000)
        $order1 = Order::updateOrCreate(
            ['id' => 1],
            [
                'client_id' => $clientAmel->id,
                'preseller_id' => $presellerKarim->id,
                'driver_id' => $driverAhmed->id,
                'supplier_id' => $brimcoDist->id,
                'status' => 'En livraison',
                'notes' => 'Faire attention lors du déchargement.',
                'scheduled_date' => Carbon::today(),
                'amount' => 150000.00,
            ]
        );
        OrderItem::updateOrCreate(
            ['order_id' => $order1->id, 'product_id' => $pBoisson->id],
            ['quantity' => 100, 'unit_price' => 720.00, 'total' => 72000.00]
        );
        OrderItem::updateOrCreate(
            ['order_id' => $order1->id, 'product_id' => $pFarine->id],
            ['quantity' => 97, 'unit_price' => 800.00, 'total' => 77600.00] // adjusted to match price of 800
        );

        // 12. Seed Payments
        Payment::updateOrCreate(
            ['id' => 101],
            [
                'client_id' => $clientPlus->id,
                'preseller_id' => $presellerYacine->id,
                'amount' => 150000.00,
                'method' => 'Chèque',
                'status' => 'Validé',
                'validated_by' => $comptable->id,
                'validated_at' => Carbon::now(),
            ]
        );

        // 13. Seed Tenders
        $tender1 = Tender::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'Fourniture de 5000 Fardeaux Eau Minérale',
                'description' => 'Recherche distributeur pour un lot important d\'eau minérale.',
                'deadline' => Carbon::today()->addDays(15),
                'target_wilaya' => 'Toutes',
                'status' => 'Actif',
            ]
        );
        TenderResponse::updateOrCreate(
            ['tender_id' => $tender1->id, 'client_id' => $clientAmel->id],
            ['price_offer' => 450000.00, 'is_winner' => false]
        );
    }
}
