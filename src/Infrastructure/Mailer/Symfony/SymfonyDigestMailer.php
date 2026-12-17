<?php

declare(strict_types=1);

namespace App\Infrastructure\Mailer\Symfony;

use App\Domain\Port\Mailer\DigestMailerInterface;
use App\Domain\ValueObject\Shared\EmailAddress;
use App\Domain\ValueObject\Shared\LanguageCode;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Contracts\Translation\TranslatorInterface;

final readonly class SymfonyDigestMailer implements DigestMailerInterface
{
    public function __construct(
        private MailerInterface $mailer,
        private TranslatorInterface $translator,
        #[Autowire('%env(MAILER_SENDER)%')]
        private string $sender,
    ) {}

    /**
     * @throws \Symfony\Component\Mailer\Exception\TransportExceptionInterface
     */
    public function sendDigest(EmailAddress $to, string $name, LanguageCode $language, array $notifications): void
    {
        $locale = $language->value();
        $this->mailer->send(
            new TemplatedEmail()
                ->from(new Address($this->sender, 'ADESS'))
                ->to(new Address($to->value(), $name))
                ->subject($this->translator->trans('digest.subject', ['%count%' => \count($notifications)], 'messages', $locale))
                ->locale($locale)
                ->htmlTemplate('email/digest.html.twig')
                ->context(['name' => $name, 'notifications' => $notifications]),
        );
    }
}
