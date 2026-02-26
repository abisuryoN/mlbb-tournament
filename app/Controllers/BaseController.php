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

    protected $notifWaitingPayment = 0;
    protected $waitingPaymentTeams = [];

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        // Load notification data for admin pages
        if (session()->get('logged_in')) {
            $teamModel = new \App\Models\TeamModel();
            $this->notifWaitingPayment = $teamModel->where('status', 'waiting_payment')->countAllResults();
            $this->waitingPaymentTeams = $teamModel->where('status', 'waiting_payment')
                ->orderBy('created_at', 'DESC')
                ->findAll(10);

            // Make available to all views
            $renderer = \Config\Services::renderer();
            $renderer->setVar('notifWaitingPayment', $this->notifWaitingPayment);
            $renderer->setVar('waitingPaymentTeams', $this->waitingPaymentTeams);
        }
    }
}
