<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * Formulaire d'inscription (créé avec make:registration-form puis adapté aux specs).
 *
 * Prénom, nom et email sont reliés à l'entité User : leurs règles (NotBlank, Email,
 * UniqueEntity) sont écrites dans User.php.
 * Le mot de passe et la case CGU ne sont pas des colonnes ("mapped" => false) :
 * leurs règles sont donc écrites ici.
 */
class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder                                          // même ordre que la maquette : Nom puis Prénom
            ->add('lastname', TextType::class, [          // colonne lastname de User
                'label' => 'Nom',
                'empty_data' => '',                       // champ vide = texte vide (et pas null, que setLastname refuse)
            ])
            ->add('firstname', TextType::class, [         // colonne firstname de User
                'label' => 'Prénom',
                'empty_data' => '',
            ])
            ->add('email', EmailType::class, [            // colonne email de User
                'label' => 'Adresse email',
                'empty_data' => '',
            ])
            // RepeatedType = deux champs qui doivent être identiques (mot de passe + confirmation)
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,            // les deux champs cachent ce qu'on tape
                'mapped' => false,                        // pas rangé dans User : le controller le hache d'abord
                'invalid_message' => 'Les mots de passe ne correspondent pas.',  // si les deux sont différents
                'first_options' => [
                    'label' => 'Mot de passe',
                    'attr' => ['autocomplete' => 'new-password'],
                ],
                'second_options' => [
                    'label' => 'Confirmation mot de passe',
                    'attr' => ['autocomplete' => 'new-password'],
                ],
                'constraints' => [
                    new NotBlank(message: 'Veuillez saisir un mot de passe.'),     // obligatoire
                    new Length(
                        min: 6,                           // règle mise par le Maker, on la garde
                        minMessage: 'Le mot de passe doit faire au moins {{ limit }} caractères.',
                        max: 4096,                        // limite max de Symfony (sécurité)
                    ),
                ],
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'label' => "J'accepte les CGU de GreenGoodies",
                'mapped' => false,                        // on ne stocke pas la case dans la base
                'constraints' => [
                    new IsTrue(message: 'Vous devez accepter les CGU.'),  // la case doit être cochée
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,                  // le formulaire remplit un objet User
        ]);
    }
}
