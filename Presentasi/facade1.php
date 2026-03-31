<?php
class ChatSystem { 
    public function createRoom($name) { 
        echo "[Chat] Membuat grup chat: $name\n"; 
    } 
}
class VideoSystem { 
    public function generateLink() { 
        echo "[Video] Membuat link Google Meet...\n"; 
    }
}
class TaskSystem { 
    public function createBoard($name) {
        echo "[Task] Membuat board untuk: $name\n";
        }
}
class FileSystem { 
    public function allocateStorage() { 
        echo "[Drive] Mengalokasikan 5GB storage...\n"; 
    }
}

// FASAD 1
class CommunicationFacade {
    private $chat, $video;
    public function __construct() {
        $this->chat = new ChatSystem(); $this->video = new VideoSystem();
    }
    public function setup($name) {
        $this->chat->createRoom($name); $this->video->generateLink();
    }
}

class ProjectManagementFacade {
    private $task, $file;
    public function __construct() {
        $this->task = new TaskSystem(); $this->file = new FileSystem();
    }
    public function setup($name) {
        $this->task->createBoard($name); $this->file->allocateStorage();
    }
}

// FASAD 2
class ConnectingUFacade {
    private $comm, $project;
    public function __construct() {
        // 
        $this->comm = new CommunicationFacade();
        $this->project = new ProjectManagementFacade();
    }
    
    public function createStudyGroup($groupName) {
        echo "--> Menyiapkan infrastruktur untuk: $groupName\n";
        $this->comm->setup($groupName);
        $this->project->setup($groupName);
        echo "Ruang Kolaborasi Siap Digunakan!\n";
    }
}

// CLIENT
echo "=== MEMBUAT RUANG DISKUSI CONNECTING-U ===\n";

$platform = new ConnectingUFacade();
$platform->createStudyGroup("Tugas Web Programming Unsika");