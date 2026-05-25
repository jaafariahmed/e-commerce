<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // Utilisateurs
        $admin = new User();
        $admin->setEmail('admin@ecommerce.com');
        $admin->setFirstName('Admin');
        $admin->setLastName('Système');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin1234'));
        $manager->persist($admin);

        $user = new User();
        $user->setEmail('user@ecommerce.com');
        $user->setFirstName('Ahmed');
        $user->setLastName('Test');
        $user->setPassword($this->passwordHasher->hashPassword($user, 'user1234'));
        $manager->persist($user);

        // Catégories
        $cat1 = new Category();
        $cat1->setName('Électronique');
        $cat1->setDescription('Smartphones, tablettes, ordinateurs.');
        $cat1->setImageUrl('https://images.unsplash.com/photo-1498049794561-7780e7231661?w=400');
        $manager->persist($cat1);

        $cat2 = new Category();
        $cat2->setName('Vêtements');
        $cat2->setDescription('Mode homme, femme et enfant.');
        $cat2->setImageUrl('https://images.unsplash.com/photo-1521369909029-2afed882baee?w=400');
        $manager->persist($cat2);

        $cat3 = new Category();
        $cat3->setName('Livres');
        $cat3->setDescription('Romans, essais, manuels.');
        $cat3->setImageUrl('https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400');
        $manager->persist($cat3);

        $cat4 = new Category();
        $cat4->setName('Sport & Loisirs');
        $cat4->setDescription('Équipements sportifs et articles de loisir.');
        $cat4->setImageUrl('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400');
        $manager->persist($cat4);

        // Produits
        $products = [
            ['name' => 'Smartphone Galaxy S24',       'price' => '799.99', 'stock' => 15, 'cat' => $cat1,
             'desc' => 'Le dernier flagship de Samsung.',
             'img'  => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400'],

            ['name' => 'Casque Sony WH-1000XM5',      'price' => '349.99', 'stock' => 8,  'cat' => $cat1,
             'desc' => 'Réduction de bruit active exceptionnelle.',
             'img'  => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400'],

            ['name' => 'Tablette iPad Air',            'price' => '699.00', 'stock' => 5,  'cat' => $cat1,
             'desc' => 'Puissance et légèreté pour la créativité.',
             'img'  => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=400'],

            ['name' => 'Veste en cuir noir',           'price' => '199.00', 'stock' => 12, 'cat' => $cat2,
             'desc' => 'Veste en cuir véritable, coupe slim.',
             'img'  => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400'],

            ['name' => 'Jean Slim Bleu',               'price' => '59.99',  'stock' => 30, 'cat' => $cat2,
             'desc' => 'Jean 100% coton, coupe slim moderne.',
             'img'  => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=400'],

            ['name' => 'Clean Code — Robert C. Martin','price' => '34.90',  'stock' => 20, 'cat' => $cat3,
             'desc' => 'Manuel de référence pour écrire du code propre.',
             'img'  => 'https://images.unsplash.com/photo-1589998059171-988d887df646?w=400'],

            ['name' => 'Le Petit Prince',              'price' => '12.50',  'stock' => 50, 'cat' => $cat3,
             'desc' => 'Le chef-d\'œuvre d\'Antoine de Saint-Exupéry.',
             'img'  => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400'],

            ['name' => 'Vélo de route Trek',           'price' => '899.00', 'stock' => 3,  'cat' => $cat4,
             'desc' => 'Vélo léger en aluminium pour longues distances.',
             'img'  => 'https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=400'],

            ['name' => 'Tapis de yoga premium',        'price' => '45.00',  'stock' => 25, 'cat' => $cat4,
             'desc' => 'Antidérapant, 6mm d\'épaisseur.',
             'img'  => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=400'],
        ];

        foreach ($products as $data) {
            $product = new Product();
            $product->setName($data['name']);
            $product->setDescription($data['desc']);
            $product->setPrice($data['price']);
            $product->setStock($data['stock']);
            $product->setImageUrl($data['img']);
            $product->setCategory($data['cat']);
            $manager->persist($product);
        }

        $manager->flush();
    }
}