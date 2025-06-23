<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;

/**
 * Dashboard Controller
 *
 */
class DashboardController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
    }

    /**
     * Sync Comics method
     *
     * @return \Cake\Http\Response|null|void
     */
    public function syncComics()
    {
        $this->request->allowMethod(['post']);
        $command = 'bin/cake sync_comics';
        $output = shell_exec($command);

        $session = $this->getRequest()->getSession();
        $session->write('sync_output', $output);

        return $this->redirect(['action' => 'lastSyncResult']);
    }

    /**
     * Sync Categories method
     *
     * @return \Cake\Http\Response|null|void
     */
    public function syncCategories()
    {
        $this->request->allowMethod(['post']);
        $command = 'bin/cake sync_categories';
        $output = shell_exec($command);

        $session = $this->getRequest()->getSession();
        $session->write('sync_output', $output);

        return $this->redirect(['action' => 'lastSyncResult']);
    }

    /**
     * Displays the result from the last sync operation.
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function lastSyncResult()
    {
        $this->request->allowMethod(['get']);
        $session = $this->getRequest()->getSession();
        $output = $session->read('sync_output');
        $session->delete('sync_output'); // Clean up session data

        if ($output === null) {
            $this->Flash->warning('No synchronization result found.');

            return $this->redirect(['action' => 'index']);
        }

        $this->set('output', $output);
        $this->render('sync_result');
    }
}
