<?php
require __DIR__.'/vendor/autoload.php';
use Symfony\Component\Dotenv\Dotenv;
(new Dotenv())->bootEnv(__DIR__.'/.env');

$kernel = new App\Kernel($_SERVER['APP_ENV'] ?? 'dev', (bool)($_SERVER['APP_DEBUG'] ?? true));
$kernel->boot();
$em = $kernel->getContainer()->get('doctrine')->getManager();

use App\Entity\User;
use App\Entity\Category;
use App\Entity\Topic;
use App\Entity\Post;

// Users
$mikail = (new User())
    ->setUsername('mikail')
    ->setEmail('mikail@unistra.fr')
    ->setPassword(password_hash('demo', PASSWORD_BCRYPT))
    ->setRoles(['ROLE_ADMIN']);
$em->persist($mikail);

$alice = (new User())
    ->setUsername('alice')
    ->setEmail('alice@example.com')
    ->setPassword(password_hash('demo', PASSWORD_BCRYPT));
$em->persist($alice);

$bob = (new User())
    ->setUsername('bob')
    ->setEmail('bob@example.com')
    ->setPassword(password_hash('demo', PASSWORD_BCRYPT));
$em->persist($bob);

// Categories
$cat1 = (new Category())->setName('General')->setSlug('general')->setDescription('Discussions generales')->setPosition(1);
$cat2 = (new Category())->setName('Symfony')->setSlug('symfony')->setDescription('Tout sur Symfony')->setPosition(2);
$cat3 = (new Category())->setName('Hors-sujet')->setSlug('hors-sujet')->setDescription('Off-topic')->setPosition(3);
$em->persist($cat1); $em->persist($cat2); $em->persist($cat3);

// Topics + Posts
$t1 = (new Topic())->setTitle('Bienvenue sur le forum !')->setSlug('bienvenue-sur-le-forum')->setAuthor($mikail)->setCategory($cat1)->pin();
$t1->addPost((new Post())->setContent('Bienvenue a tous ! Ce forum est un projet pedagogique LP DWCA 2025/2026.')->setAuthor($mikail));
$t1->addPost((new Post())->setContent('Bonjour Mikail ! Heureux de rejoindre le forum.')->setAuthor($alice));
$em->persist($t1);

$t2 = (new Topic())->setTitle('Comment installer Symfony ?')->setSlug('comment-installer-symfony')->setAuthor($alice)->setCategory($cat2);
$t2->addPost((new Post())->setContent('Quelqu\'un peut m\'expliquer comment installer Symfony 5 ?')->setAuthor($alice));
$t2->addPost((new Post())->setContent('Avec Composer : composer create-project symfony/skeleton:"^5.4" mon-projet')->setAuthor($mikail));
$t2->addPost((new Post())->setContent('Merci, ca marche !')->setAuthor($alice));
$em->persist($t2);

$t3 = (new Topic())->setTitle('Doctrine ORM : retours d\'experience')->setSlug('doctrine-orm-retours')->setAuthor($bob)->setCategory($cat2);
$t3->addPost((new Post())->setContent('Doctrine est puissant mais la courbe d\'apprentissage est raide.')->setAuthor($bob));
$em->persist($t3);

$em->flush();
echo "Seeded: " . count([$mikail, $alice, $bob]) . " users, 3 categories, 3 topics, 6 posts\n";
