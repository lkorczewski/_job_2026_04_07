<?php

declare(strict_types=1);

namespace App\Tests\Utils;

use Exception;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\Serializer\SerializerInterface;

trait JsonSerializationTrait
{
    private ?SerializerInterface $serializer = null;

    /**
     * @throws Exception
     */
    protected function json(mixed $obj): string
    {
        return $this->getSerializer()->serialize($obj, 'json');
    }

    /**
     * @throws Exception
     */
    protected function toArray(KernelBrowser $client): array
    {
        $content = $client->getResponse()->getContent();
        return json_decode($content, true);
    }

    /**
     * @throws Exception
     */
    protected function object(string $json, string $class): mixed
    {
        return $this->getSerializer()->deserialize($json, $class, 'json');
    }

    /**
     * @throws Exception
     */
    protected function convert(array $data, string $class): mixed
    {
        return $this->getSerializer()->deserialize(json_encode($data), $class, 'json');
    }

    /**
     * @throws Exception
     */
    protected function responseObject(KernelBrowser $client, string $class): mixed
    {
        $content = $client->getResponse()->getContent();
        return $this->object($content, $class);
    }

    /**
     * @throws Exception
     */
    protected function responseObjects(KernelBrowser $client, string $class): array
    {
        $content = $client->getResponse()->getContent();
        $array = json_decode($content, true);
        $result = [];
        foreach ($array as $item) {
            $result[] = $this->convert($item, $class);
        }
        return $result;
    }

    /**
     * @throws Exception
     */
    private function getSerializer(): SerializerInterface
    {
        return self::getContainer()->get(SerializerInterface::class);
    }

}