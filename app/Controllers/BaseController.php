<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    protected $helpers = ['form', 'url', 'text', 'html', 'session'];
    protected $data = [];

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        
        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Initialize common data
        $this->data = [
            'site_name' => env('BRAND_NAME', 'Kind Massage'),
            'site_tagline' => env('BRAND_TAGLINE', 'Relaksasi Nyaman, Pelayanan Berkesan'),
            'whatsapp_number' => env('WHATSAPP_NUMBER', ''),
            'whatsapp_message' => env('WHATSAPP_MESSAGE', ''),
        ];
    }

    /**
     * Return JSON response
     */
    protected function json($data = [], $code = 200)
    {
        return $this->response
            ->setHeader('Content-Type', 'application/json')
            ->setStatusCode($code)
            ->setBody(json_encode($data));
    }

    /**
     * Check if request is AJAX
     */
    protected function isAjax()
    {
        return $this->request->isAJAX();
    }

    /**
     * Render view with data
     */
    protected function render($view, $data = [])
    {
        $data = array_merge($this->data, $data);
        return view($view, $data);
    }

    /**
     * Redirect with message
     */
    protected function redirectWithMessage($url, $message, $type = 'success')
    {
        session()->setFlashdata('message', $message);
        session()->setFlashdata('message_type', $type);
        return redirect()->to($url);
    }
}
