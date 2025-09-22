<?php

if (!function_exists('notify')) {
    function notify()
    {
        
        return new class {
            private function push($data)
            {
                $all = session()->get('notify', []);
                $all[] = $data;
                session()->flash('notify', $all);
            }

            public function success($message, $title = 'Sukses', $icon = 'fa fa-check')
            {
                session()->flash('notify', [
                    'type' => 'success',
                    'title' => $title,
                    'message' => $message,
                    'icon' => $icon,
                ]);
                $this->push([
                    'type' => 'success',
                    'title' => $title,
                    'message' => $message,
                    'icon' => $icon,
                    
                ]);
            }

            public function error($message, $title = 'Error', $icon = 'fa fa-times')
            {
                session()->flash('notify', [
                    'type' => 'danger',
                    'title' => $title,
                    'message' => $message,
                    'icon' => $icon,
                ]);
                $this->push([
                    'type' => 'danger',
                    'title' => $title,
                    'message' => $message,
                    'icon' => $icon,
                ]);
            }

            public function warning($message, $title = 'Peringatan', $icon = 'fa fa-exclamation-triangle')
            {
                session()->flash('notify', [
                    'type' => 'warning',
                    'title' => $title,
                    'message' => $message,
                    'icon' => $icon,
                ]);
                $this->push([
                    'type' => 'warning',
                    'title' => $title,
                    'message' => $message,
                    'icon' => $icon,
                ]);
            }

            public function info($message, $title = 'Info', $icon = 'fa fa-info-circle')
            {
                session()->flash('notify', [
                    'type' => 'info',
                    'title' => $title,
                    'message' => $message,
                    'icon' => $icon,
                ]);
                $this->push([
                    'type' => 'info',
                    'title' => $title,
                    'message' => $message,
                    'icon' => $icon,
                ]);
            }
        };
    }
}
