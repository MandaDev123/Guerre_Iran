<?php

class Image
{
    private ?int $id;
    private string $url;
    private int $idPublication;

    public function __construct(?int $id, string $url, int $idPublication)
    {
        $this->id = $id;
        $this->url = $url;
        $this->idPublication = $idPublication;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function setUrl(string $url): void
    {
        $this->url = $url;
    }

    public function getIdPublication(): int
    {
        return $this->idPublication;
    }

    public function setIdPublication(int $idPublication): void
    {
        $this->idPublication = $idPublication;
    }
}
