<?php
namespace App\Controllers;

use App\Models\Url;
use App\Core\Helpers;


class UrlController
{
    private Url $model;
    private string $baseUrl;

    public function __construct(string $baseUrl)
    {
        $this->model = new Url();
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    public function shorten(): void
    {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input) || empty($input['url'])) {
            Helpers::jsonResponse(['error' => 'url required'], 400);
        }

        $url = trim($input['url']);
        if (!Helpers::isValidUrl($url)) {
            Helpers::jsonResponse(['error' => 'invalid url'], 400);
        }

        $expiresAt = null;
        if (!empty($input['expires_in_days'])) {
            $days = (int)$input['expires_in_days'];
            if ($days > 0) {
                $expiresAt = date('Y-m-d H:i:s', strtotime("+$days days"));
            }
        }

        $tries = 0;
        do {
            $linkLength = 6;
            $shortCode = Helpers::generateShortCode($linkLength);
            $tries++;
            if ($tries > 10) {
                Helpers::jsonResponse(['error' => 'could not generate unique code'], 500);
            }
        } while ($this->model->existsShortCode($shortCode));

        $this->model->create($url, $shortCode, $expiresAt);
        Helpers::jsonResponse(['short_url' => $this->baseUrl . '/' . $shortCode], 201);
    }

    public function redirect(string $shortCode): void
    {
        $row = $this->model->findByShortCode($shortCode);

        if (!$row) {
            http_response_code(404);
            echo "Not Found";
            exit;
        }

        //check for expiration link
        if ($row['expires_at'] !== null && strtotime($row['expires_at']) < time()) {
            http_response_code(410);
            echo "Link expired";
            exit;
        }

        //counting click
        $this->model->incrementClicks((int)$row['id']);

        //redirecting
        header("Location: " . $row['original_url'], true, 301);
        exit;
    }

    public function list(): void
    {
        $rows = $this->model->listAll();
        Helpers::jsonResponse($rows);
    }

    public function delete($id): void
    {
        if (!ctype_digit((string)$id)) {
            Helpers::jsonResponse(['error' => 'invalid id'], 400);
        }

        $ok = $this->model->deleteById((int)$id);
        Helpers::jsonResponse(['deleted' => $ok]);
    }
}
