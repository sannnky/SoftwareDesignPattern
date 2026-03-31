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
        echo "[Task] Membuat Kanban board untuk: $name\n"; 
    }
}
class FileSystem { 
    public function allocateStorage() { 
        echo "[Drive] Mengalokasikan 5GB storage...\n"; 
    }
}

// CLIENT
$chat = new ChatSystem();
$video = new VideoSystem();
$task = new TaskSystem();
$file = new FileSystem();

$namaGrup = "Tugas Web Programming Unsika";


$chat->createRoom($namaGrup);
$video->generateLink();
$task->createBoard($namaGrup);
$file->allocateStorage();

echo "Ruang Kolaborasi Siap!\n";