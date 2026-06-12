<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Joomla;

use Joomla\CMS\Factory;
use Joomla\CMS\Mail\MailHelper;
use Joomla\CMS\Mail\MailerFactoryInterface;
use Joomla\CMS\Mail\MailerInterface as JoomlaMailerInterface;
use Joomla\Registry\Registry;
use YOOtheme\Config as Yooconfig;
use YOOtheme\File;
use YOOtheme\Path;
use YOOtheme\Str;
use ZOOlanders\YOOessentials\Mailer as MailerInterface;

class Mailer implements MailerInterface
{
    public JoomlaMailerInterface $mailer;

    public Registry $config;

    public Yooconfig $yooconfig;

    public function __construct(Yooconfig $yooconfig)
    {
        $this->config = Factory::getApplication()->getConfig();
        $this->mailer = Factory::getContainer()->get(MailerFactoryInterface::class)->createMailer();
        $this->yooconfig = $yooconfig;
    }

    public function setFrom(string $email, string $name = ''): MailerInterface
    {
        if (empty($email)) {
            $email = $this->config->get('mailfrom');
        }

        if (empty($name)) {
            $name = $this->config->get('fromname');
        }

        if (MailHelper::isEmailAddress($email)) {
            $this->mailer->setFrom($email, $name, false);
        }

        return $this;
    }

    public function addRecipient(string $email, string $name = ''): MailerInterface
    {
        if (MailHelper::isEmailAddress($email)) {
            $this->mailer->addRecipient($email, $name);
        }

        return $this;
    }

    public function addCc(string $email, string $name = ''): MailerInterface
    {
        if (MailHelper::isEmailAddress($email)) {
            $this->mailer->addCc($email, $name);
        }

        return $this;
    }

    public function addBcc(string $email, string $name = ''): MailerInterface
    {
        if (MailHelper::isEmailAddress($email)) {
            $this->mailer->addBcc($email, $name);
        }

        return $this;
    }

    public function addReplyTo(string $email, string $name = ''): MailerInterface
    {
        if (MailHelper::isEmailAddress($email)) {
            $this->mailer->addReplyTo($email, $name);
        }

        return $this;
    }

    public function setSubject(string $subject): MailerInterface
    {
        $this->mailer->setSubject($subject);

        return $this;
    }

    public function setBody(string $content): MailerInterface
    {
        $this->mailer->setBody($content);

        return $this;
    }

    public function setAltBody(string $content): MailerInterface
    {
        $this->mailer->AltBody = $content;

        return $this;
    }

    public function isHtml(bool $isHtml): MailerInterface
    {
        $this->mailer->isHtml($isHtml);

        return $this;
    }

    public function addAttachment(string $filePath): MailerInterface
    {
        if (!Str::startsWith($filePath, '~') && !Path::isAbsolute($filePath)) {
            $filePath = "~/$filePath";
        }

        if (File::exists($filePath)) {
            $this->mailer->addAttachment(Path::resolve($filePath));
        }

        return $this;
    }

    public function send(): bool
    {
        $result = $this->mailer->send();

        if ($result instanceof \Exception) {
            throw $result;
        }

        if (!$result) {
            throw new \Exception($this->mailer->ErrorInfo ?: 'There was an error sending the email.');
        }

        return $result;
    }
}
