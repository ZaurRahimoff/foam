<?php

namespace App\Utils;

class YoutubeUtil
{
    private ?string $embedId = null;

    public function __construct(private string $source)
    {
        $this->convert();
    }

    private function convert()
    {
        $parameters = [];

        $patterns = [
            "/^https:\/{2}www\.youtube.com\/watch\?v=(.*)$/",
            "/^https:\/{2}www\.youtube.com\/shorts\/(.*)$/"
        ];

        foreach ( $patterns as $pattern ) {
            $state = preg_match($pattern, $this->source, $matches);

            if ( $state > 0 ) {
                $parameters = $matches;

                break;
            }
        }

        $this->embedId = (
            empty($parameters)
            ? null
            : end($parameters)
        );
    }

    public function render(): null|string
    {
        if ( is_null($this->embedId) ) {
            return null;
        }

        return sprintf(
            "<iframe src='https://www.youtube.com/embed/%s' width='290' height='190' frameborder='0' allowfullscreen></iframe>",
            $this->embedId
        );
    }
}