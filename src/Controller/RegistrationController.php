<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Form\UpdateuserType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

class RegistrationController extends AbstractController
{


    // #[Route('/listeuser', name: 'app_registration_user', methods: ['GET'])]
    // public function listeUser(UserRepository $userRepository): Response {
    //        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
    //     if (!$this->isGranted('ROLE_ADMIN')) {
    //        throw $this->createAccessDeniedException('Accès réfusé, vous n\'avez pas les droits d\'accès ici!');
    //     }
    //     $ids = $this->getUser()->getSiteiua()->getId();
    //     $user = $userRepository->findBy(['deletedAt' => NULL, 'siteiua' => $ids]);
    //     return $this->render('registration/user.html.twig', [
    //                 'users' => $user,
    //     ]);
    // }
    #[Route('/{id}/uservalidate/', name: 'app_registration_active', methods: ['POST'])]
    public function validateUser(Request $request, User $user, EntityManagerInterface $entityManager): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        if (!$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Accès réfusé, vous n\'avez pas les droits d\'accès ici!');
        }
        if ($this->isCsrfTokenValid('active' . $user->getId(), $request->request->get('_token'))) {


            $user->setEtat(1);


            $this->addFlash('message', 'Activation du compte avec succès.');
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_liste_utilisateur');
    }
    #[Route('/{id}/userinvalidate/', name: 'app_registration_inactive', methods: ['POST'])]
    public function invalidateUser(Request $request, User $user, EntityManagerInterface $entityManager): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        if (!$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Accès réfusé, vous n\'avez pas les droits d\'accès ici!');
        }
        if ($this->isCsrfTokenValid('active' . $user->getId(), $request->request->get('_token'))) {


            $user->setEtat(0);


            $this->addFlash('message', 'Désactivtion du compte avec succès.');
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_liste_utilisateur');
    }
 
    #[Route('/{id}/deleteuser', name: 'app_registration_delete', methods: ['POST'])]
    public function deleteUser(Request $request, User $user, EntityManagerInterface $entityManager): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        if (!$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Accès réfusé, vous n\'avez pas les droits d\'accès ici!');
        }
        if ($this->isCsrfTokenValid('delete' . $user->getId(), $request->request->get('_token'))) {
           $user->setEtat(0);
           $this->addFlash('message', 'Fermeture du compte avec succès.');
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_liste_utilisateur');
    }

//     #[Route('/register', name: 'app_register')]
//     public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response {
//         $user = new User();
//         $form = $this->createForm(RegistrationFormType::class, $user);
//         $form->handleRequest($request);
//         if ($form->isSubmitted() && $form->isValid()) {

// // Ouverture de compte revient a creer le compte entreprise et correspondre a user cree en meme temps
 

//             $brochureFile = $form->get('brochure')->getData();

//             // this condition is needed because the 'brochure' field is not required
//             // so the PDF file must be processed only when a file is uploaded
//             if ($brochureFile) {
//                 $originalFilename = pathinfo($brochureFile->getClientOriginalName(), PATHINFO_FILENAME);
//                 // this is needed to safely include the file name as part of the URL
//                 $safeFilename = $slugger->slug($originalFilename);
//                 $newFilename = $safeFilename . '-' . uniqid() . '.' . $brochureFile->guessExtension();

//                 // Move the file to the directory where brochures are stored
//                 try {
//                     $brochureFile->move(
//                             $this->getParameter('images_directory'),
//                             $newFilename
//                     );
//                 } catch (FileException $e) {
                  
//                 } 

//                 // updates the 'brochureFilename' property to store the PDF file name
//                 // instead of its contents
//                 $user->setBrochureFilename($newFilename);
//             }
//             $user->setEtat(1);
// // encode the plain password
//             $user->setPassword(
//                     $userPasswordHasher->hashPassword(
//                             $user,
//                             $form->get('plainPassword')->getData()
//                     )
//             );
//             $entityManager->persist($user);
//             $entityManager->flush();

//             // do anything else you need here, like send an email

//             return $this->redirectToRoute('app_registration_user');
//         }

//         return $this->render('registration/register.html.twig', [
//                     'user' => $user,
//                     'form' => $form,
//         ]);
//     }

    
    // #[Route('/{id}/modifuser', name: 'app_user_edit', methods: ['GET', 'POST'])]
    // public function editUser(Request $request, UserPasswordHasherInterface $userPasswordHasher, User $user, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response {
    //     $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
    //     if (!$this->isGranted('ROLE_ADMIN')) {
    //         throw $this->createAccessDeniedException('Accès réfusé, vous n\'avez pas les droits d\'accès ici!');
    //     }

    //     $form = $this->createForm(UpdateuserType::class, $user);
    //     $form->handleRequest($request);

    //     if ($form->isSubmitted() && $form->isValid()) {

    //         $brochureFile2 = $form->get('brochure')->getData();

    //         // this condition is needed because the 'brochure' field is not required
    //         // so the PDF file must be processed only when a file is uploaded
    //         if ($brochureFile2) {
    //             $originalFilename2 = pathinfo($brochureFile2->getClientOriginalName(), PATHINFO_FILENAME);
    //             // this is needed to safely include the file name as part of the URL
    //             $safeFilename2 = $slugger->slug($originalFilename2);
    //             $newFilename2 = $safeFilename2 . '-' . uniqid() . '.' . $brochureFile2->guessExtension();

    //             // Move the file to the directory where brochures are stored
    //             try {
    //                 $brochureFile2->move(
    //                         $this->getParameter('images_directory'),
    //                         $newFilename2
    //                 );
    //             } catch (FileException $e) {
    //                 // ... handle exception if something happens during file upload
    //             }

    //             // updates the 'brochureFilename' property to store the PDF file name
    //             // instead of its contents
    //             $user->setBrochureFilename($newFilename2);
    //         }
      

    //         // encode the plain password
    //         $user->setPassword(
    //                 $userPasswordHasher->hashPassword(
    //                         $user,
    //                         $form->get('plainPassword')->getData()
    //                 )
    //         );
    //         $entityManager->persist($user);
    //         $this->addFlash('message', 'Modification avec succès');
    //         $entityManager->flush();

    //         return $this->redirectToRoute('app_registration_user', [], Response::HTTP_SEE_OTHER);
    //     }

    //     return $this->render('registration/update.html.twig', [
    //                 'user' => $user,
    //                 'form' => $form,
    //     ]);
    // }
    #[Route('/newuser', name: 'app_new_user')]
    public function newuser(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response {      
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
// Ouverture de compte revient a creer le compte entreprise et correspondre a user cree en meme temps
 
            $brochureFile = $form->get('brochure')->getData();
        dd($brochureFile);
            // this condition is needed because the 'brochure' field is not required
            // so the PDF file must be processed only when a file is uploaded
            if ($brochureFile) {
                $originalFilename = pathinfo($brochureFile->getClientOriginalName(), PATHINFO_FILENAME);
                // this is needed to safely include the file name as part of the URL
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $brochureFile->guessExtension();

                // Move the file to the directory where brochures are stored
                try {
                    $brochureFile->move(
                            $this->getParameter('images_directory'),
                            $newFilename
                    );
                } catch (FileException $e) {
                  
                } 

                // updates the 'brochureFilename' property to store the PDF file name
                // instead of its contents
                $user->setBrochureFilename($newFilename);
            }
            $user->setEtat(1);
// encode the plain password
            $user->setPassword(
                    $userPasswordHasher->hashPassword(
                            $user,
                            $form->get('plainPassword')->getData()
                    )
            );
            $entityManager->persist($user);
            $entityManager->flush();

            // do anything else you need here, like send an email

            return $this->redirectToRoute('app_login');
        }
        return $this->render('registration/register.html.twig', [
                    'user' => $user,
                    'form' => $form,
        ]);
    }
    #[Route('/newusers', name: 'app_new_users')]
    public function newusers(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response {      
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {

// Ouverture de compte revient a creer le compte entreprise et correspondre a user cree en meme temps
 
            $brochureFile = $form->get('brochure')->getData();

            // this condition is needed because the 'brochure' field is not required
            // so the PDF file must be processed only when a file is uploaded
            if ($brochureFile) {
                $originalFilename = pathinfo($brochureFile->getClientOriginalName(), PATHINFO_FILENAME);
                // this is needed to safely include the file name as part of the URL
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $brochureFile->guessExtension();

                // Move the file to the directory where brochures are stored
                try {
                    $brochureFile->move(
                            $this->getParameter('images_directory'),
                            $newFilename
                    );
                } catch (FileException $e) {
                  
                } 

                // updates the 'brochureFilename' property to store the PDF file name
                // instead of its contents
                $user->setBrochureFilename($newFilename);
            }
            $ids = $this->getUser()->getSiteiua();
            $user->setSiteiua($ids);
            $user->setEtat(1);
// encode the plain password
            $user->setPassword(
                    $userPasswordHasher->hashPassword(
                            $user,
                            $form->get('plainPassword')->getData()
                    )
            );
            $entityManager->persist($user);
            $entityManager->flush();

            // do anything else you need here, like send an email

            return $this->redirectToRoute('app_liste_utilisateur');
        }

        return $this->render('registration/register.html.twig', [
                    'user' => $user,
                    'form' => $form,
        ]);
    }
    #[Route('/listeutilisateur', name: 'app_liste_utilisateur', methods: ['GET'])]
    public function listeutilisateur(UserRepository $userRepository): Response {
           $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        if (!$this->isGranted('ROLE_ADMIN')) {
           throw $this->createAccessDeniedException('Accès réfusé, vous n\'avez pas les droits d\'accès ici!');
        }
        $ids = $this->getUser()->getSiteiua()->getId();
        $user = $userRepository->findBy(['siteiua' => $ids]);
        return $this->render('registration/user.html.twig', [
                    'titles' => '',
                    'users' => $user,
        ]);
    }
    #[Route('/{id}/ModifierUtilisateur', name: 'app_utilisateur_modifier', methods: ['GET', 'POST'])]
    public function ModifierUtilisateur(Request $request, UserPasswordHasherInterface $userPasswordHasher, User $user, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        if (!$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Accès réfusé, vous n\'avez pas les droits d\'accès ici!');
        }

        $form = $this->createForm(UpdateuserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $brochureFile2 = $form->get('brochure')->getData();

            // this condition is needed because the 'brochure' field is not required
            // so the PDF file must be processed only when a file is uploaded
            if ($brochureFile2) {
                $originalFilename2 = pathinfo($brochureFile2->getClientOriginalName(), PATHINFO_FILENAME);
                // this is needed to safely include the file name as part of the URL
                $safeFilename2 = $slugger->slug($originalFilename2);
                $newFilename2 = $safeFilename2 . '-' . uniqid() . '.' . $brochureFile2->guessExtension();

                // Move the file to the directory where brochures are stored
                try {
                    $brochureFile2->move(
                            $this->getParameter('images_directory'),
                            $newFilename2
                    );
                } catch (FileException $e) {
                    // ... handle exception if something happens during file upload
                }

                // updates the 'brochureFilename' property to store the PDF file name
                // instead of its contents
                $user->setBrochureFilename($newFilename2);
            }
      

            // encode the plain password
            $user->setPassword(
                    $userPasswordHasher->hashPassword(
                            $user,
                            $form->get('plainPassword')->getData()
                    )
            );
            $entityManager->persist($user);
            $this->addFlash('message', 'Modification avec succès');
            $entityManager->flush();

            return $this->redirectToRoute('app_liste_utilisateur', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('registration/update.html.twig', [
                    'titles' => '',
                    'user' => $user,
                    'form' => $form,
        ]);
    }
}
