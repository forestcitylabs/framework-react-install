<?php

namespace Application\Controller;

use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Twig\Environment;

class EntryController
{
    public function __construct(
        private Environment $twig,
        private ResponseFactoryInterface $response_factory,
        private StreamFactoryInterface $stream_factory,
    ) {
    }

    public function entry(): ResponseInterface
    {
        return $this->response_factory->createResponse()->withBody(
            $this->stream_factory->createStream(
                $this->twig->render('entry.html.twig')
            )
        );
    }
}
