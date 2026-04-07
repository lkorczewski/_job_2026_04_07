<?php

declare(strict_types=1);

namespace App\Form\Security;

use App\Model\Security\LoginModel;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use function Symfony\Component\Translation\t;

class LoginType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('login', TextType::class, [
                'label' => t('security.login.form.login'),
                'required' => true,
            ])
            ->add('password', PasswordType::class, [
                'label' => t('security.login.form.password'),
                'required' => true,
            ])
            ->add('login_button', SubmitType::class, [
                'label' => t('security.login.form.login_button'),
                'attr' => [
                    'class' => 'btn-primary',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => LoginModel::class,
            'csrf_token_id' => 'authenticate',
        ]);
    }
}
