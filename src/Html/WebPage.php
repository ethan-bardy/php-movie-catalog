<?php

declare(strict_types=1);

namespace Html;

class WebPage
{
    private string $head = "";
    private string $title = "";
    private string $body = "";

    /**
     * @param string $title
     */
    public function __construct(string $title = "")
    {
        $this->title = $title;
    }

    public function getHead(): string
    {
        return $this->head;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    /**
     * @param string $content
     * @return void
     * Ajouter un contenu dans $this->head.
     */
    public function appendToHead(string $content): void
    {
        $this->head .= $content;
    }

    /**
     * @param string $css
     * @return void
     * Ajouter un contenu CSS dans $this->head.
     */
    public function appendCss(string $css): void
    {
        $this->head .= <<<html
                            <style>
                            $css
                            </style>
                        html;
    }

    /**
     * @param string $url
     * @return void
     * Ajouter l'URL d'un script CSS dans $this->head.
     */
    public function appendCssUrl(string $url): void
    {
        $this->head .= '<link rel="stylesheet" href="' . $this->escapeString($url) . '">' . PHP_EOL;
    }

    /**
     * @param string $js
     * @return void
     * Ajouter un contenu JavaScript dans $this->head.
     */
    public function appendJs(string $js): void
    {
        $this->head .= "<script>\n" . $js . "\n</script>\n";
    }

    /**
     * @param string $url
     * @return void
     * Ajouter l'URL d'un script JavaScript dans $this->head.
     */
    public function appendJsUrl(string $url): void
    {
        $this->head .= <<<html
                            <script src='$url'></script>
                        html;
    }

    /**
     * @param string $content
     * @return void
     * Ajouter un contenu dans $this->body.
     */
    public function appendContent(string $content): void
    {
        $this->body .= $content;
    }

    /**
     * @return string
     * Produire la page Web complète.
     */
    public function toHTML(): string
    {
        return <<<HTML
             <!DOCTYPE html>
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>$this->title</title>
                {$this->getHead()}
            </head>
            <body>
            {$this->getBody()}
            </body>
            </html>
            HTML;
    }

    /**
     * @param string $string
     * @return string
     * Protéger les caractères spéciaux pouvant dégrader la page web
     */
    public function escapeString(string $string): string
    {
        return htmlspecialchars($string, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * @return string
     * Donner la date et l'heure de la dernière modification du script principal
     */
    public static function getLastModification(): string
    {
        return date("d/m/Y-H:i:s", getlastmod() + 7200);
    }

}

