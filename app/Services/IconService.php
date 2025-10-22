<?php
namespace App\Services;

class IconService
{

  public function getFileTypeFromExtension($extension){
    return match ($extension) {
      // 🧾 Documents
      'doc', 'docx', 'rtf' => 'word',
      'pdf' => 'pdf',
      'txt', 'md', 'log' => 'text',

      // 📊 Spreadsheets
      'xls', 'xlsx' => 'excel',
      'csv' => 'csv',
      'ods' => 'spreadsheet',

      // 🖼️ Images
      'jpg', 'jpeg', 'png', 'gif', 'bmp', 'tiff', 'webp', 'svg', 'heic' => 'image',

      // 🎞️ Media
      'mp4', 'mkv', 'avi', 'mov', 'wmv', 'flv', 'webm' => 'video',
      'mp3', 'wav', 'flac', 'ogg', 'm4a', 'aac' => 'audio',

      // 📦 Archives
      'zip', 'rar', '7z', 'tar', 'gz', 'bz2' => 'archive',

      // 🧠 Data / Code
      'json', 'xml', 'yaml', 'yml' => 'data',
      'html', 'htm', 'css', 'scss', 'js', 'ts', 'vue', 'php', 'py', 'rb', 'java', 'c', 'cpp', 'cs', 'go', 'rs' => 'code',
      'sql' => 'database',

      // 📑 Presentations
      'ppt', 'pptx', 'key', 'odp' => 'powerpoint',


      default => 'file',
  };
  }

}