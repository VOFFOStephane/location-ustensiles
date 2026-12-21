<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\User;
use App\Entity\Category;
use App\Entity\Product;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\String\Slugger\SluggerInterface;
use Faker\Factory;
class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
        private SluggerInterface $slugger
    ) {
    }
    public function load(ObjectManager $manager): void
    {

            $faker = Factory::create('fr_BE');
            $admin = new User();

        $admin->setFirstname('admin');

        $admin->setLastname('digitaladmin');

        $admin->setEmail('admin@digitalrent.be');
        $admin->setPhone('0465984368');
        $admin->setAddress(
            $faker->streetAddress() . ', ' .
            $faker->postcode() . ' ' .
            $faker->city()
        );

        $admin->setRoles(['ROLE_ADMIN']);

        $admin->setPassword(
                $this->passwordHasher->hashPassword(
                    $admin,
                    'Admin123!'
                )
            );

        $admin->setIsDisabled(false);

        $manager->persist($admin);
        //users
        for ($i = 1; $i <= 3; $i++) {

            $user = new User();

            $user->setEmail('user' . $i . '@digitalrent.be');

            $user->setFirstname($faker->firstName());

            $user->setLastname($faker->lastName());

            $user->setPhone('0470' . str_pad((string) $i, 6, '0', STR_PAD_LEFT));

            $user->setAddress($faker->streetAddress() . ', ' .
                $faker->postcode() . ' ' . $faker->city());

            $user->setPassword(
                $this->passwordHasher->hashPassword(
                    $user,
                    'User123!'
                )
            );

            $user->setIsDisabled(false);

            $manager->persist($user);
        }


    //categories
        $categoryNames = [
            'Casseroles',
            'Poêles',
            'Ustensiles de pâtisserie',
            'Vaisselle',
            'Matériel de cuisson'
        ];

        $categories = [];

        foreach ($categoryNames as $name) {

            $category = new Category();

            $category->setName($name);

            $category->setSlug(
                $this->slugger->slug($name)->lower()->toString()
            );

            $category->setIsDisabled(false);

            $manager->persist($category);

            $categories[] = $category;
        }

        // Liste des produits
        $productNames = [
            'Casserole inox 20 cm',
            'Casserole inox 24 cm',
            'Poêle antiadhésive 28 cm',
            'Poêle en fonte',
            'Moule à gâteau',
            'Moule à muffins',
            'Fouet professionnel',
            'Rouleau à pâtisserie',
            'Assiettes plates',
            'Assiettes creuses',
            'Verres à eau',
            'Service de couverts',
            'Plat à gratin',
            'Marmite professionnelle',
            'Cuiseur vapeur'
        ];
        foreach ($productNames as $name) {

            $product = new Product();

            $product->setName($name);

            $product->setDescription($faker->paragraph(3));

            $product->setPricePerDay(
                number_format($faker->randomFloat(2, 5, 50), 2, '.', '')
            );

            $product->setCautionAmount(
                number_format($faker->randomFloat(2, 20, 150), 2, '.', '')
            );

            $product->setQuantityTotal(
                $faker->numberBetween(1, 20)
            );

            $product->setIsDisabled(false);

            $product->setCategory(
                $categories[array_rand($categories)]
            );

            $manager->persist($product);
        }




            $manager->flush();

    }
}
