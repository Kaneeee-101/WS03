<?php 

namespace Framework\Middleware;

use Framework\Session;

class Authorize
{   
     public function isAuthenticated()
     {  
        // Application stores the logged-in user under the 'user' key
        return Session::has('user') && !empty(Session::get('user')['id']);
     }


        public function handle($role)
        {
            // 'auth' => route requires authentication; redirect to login when not authenticated
            if ($role === 'auth' && !$this->isAuthenticated()) {
                redirect('/auth/login');
            }

            // 'guest' => route should be accessible only to guests; redirect authenticated users away
            if ($role === 'guest' && $this->isAuthenticated()) {
                redirect('/');
            }
                
        }
    }    
