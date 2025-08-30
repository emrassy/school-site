<?php

/*
 * File ini adalah bagian dari Composer.
 *
 * (c) Nils Adermann <naderman@naderman.de>
 *     Jordi Boggiano <j.boggiano@seld.be>
 *
 * Untuk informasi lengkap tentang hak cipta dan lisensi, silakan lihat file LICENSE
 * yang disertakan bersama source code ini.
 */

namespace Composer\Autoload;

/**
 * ClassLoader mengimplementasikan pemuatan kelas (class loader) sesuai standar PSR-0, PSR-4, dan classmap.
 *
 *     $loader = new \Composer\Autoload\ClassLoader();
 *
 *     // mendaftarkan kelas dengan namespace
 *     $loader->add('Symfony\Component', __DIR__.'/component');
 *     $loader->add('Symfony',           __DIR__.'/framework');
 *
 *     // mengaktifkan autoloader
 *     $loader->register();
 *
 *     // untuk mengaktifkan pencarian di include_path (misalnya untuk paket PEAR)
 *     $loader->setUseIncludePath(true);
 *
 * Pada contoh ini, jika Anda mencoba menggunakan kelas di namespace Symfony\Component
 * atau salah satu turunannya (misalnya Symfony\Component\Console),
 * maka autoloader akan terlebih dahulu mencari kelas tersebut di dalam direktori component/
 * kemudian mencoba di direktori framework/ jika belum ditemukan,
 * sebelum akhirnya menyerah.
 *
 * Kelas ini terinspirasi dari Symfony UniversalClassLoader.
 *
 * @author Fabien Potencier <fabien@symfony.com>
 * @author Jordi Boggiano <j.boggiano@seld.be>
 * @see    https://www.php-fig.org/psr/psr-0/
 * @see    https://www.php-fig.org/psr/psr-4/
 */
class ClassLoader
{
    /** @var \Closure(string):void */
    private static $includeFile;

    /** @var string|null */
    private $vendorDir;

    // PSR-4
    /**
     * @var array<string, array<string, int>>
     * Menyimpan panjang prefix untuk PSR-4
     */
    private $prefixLengthsPsr4 = array();
    /**
     * @var array<string, list<string>>
     * Menyimpan direktori untuk setiap prefix PSR-4
     */
    private $prefixDirsPsr4 = array();
    /**
     * @var list<string>
     * Menyimpan direktori fallback untuk PSR-4
     */
    private $fallbackDirsPsr4 = array();

    // PSR-0
    /**
     * Daftar prefix PSR-0
     *
     * Tersusun sebagai array('F (huruf pertama)' => array('Foo\Bar (prefix penuh)' => array('path', 'path2')))
     *
     * @var array<string, array<string, list<string>>>
     */
    private $prefixesPsr0 = array();
    /**
     * @var list<string>
     * Direktori fallback untuk PSR-0
     */
    private $fallbackDirsPsr0 = array();

    /** @var bool */
    private $useIncludePath = false;

    /**
     * @var array<string, string>
     * Peta classmap: nama kelas => path file
     */
    private $classMap = array();

    /** @var bool */
    private $classMapAuthoritative = false;

    /**
     * @var array<string, bool>
     * Menyimpan daftar kelas yang tidak ditemukan
     */
    private $missingClasses = array();

    /** @var string|null */
    private $apcuPrefix;

    /**
     * @var array<string, self>
     * Loader yang sudah diregistrasikan, berdasarkan vendorDir
     */
    private static $registeredLoaders = array();

    /**
     * Konstruktor ClassLoader
     *
     * @param string|null $vendorDir
     */
    public function __construct($vendorDir = null)
    {
        $this->vendorDir = $vendorDir;
        self::initializeIncludeClosure();
    }

    /**
     * Mengembalikan daftar prefix PSR-0
     *
     * @return array<string, list<string>>
     */
    public function getPrefixes()
    {
        if (!empty($this->prefixesPsr0)) {
            return call_user_func_array('array_merge', array_values($this->prefixesPsr0));
        }

        return array();
    }

    /**
     * Mengembalikan daftar prefix PSR-4
     *
     * @return array<string, list<string>>
     */
    public function getPrefixesPsr4()
    {
        return $this->prefixDirsPsr4;
    }

    /**
     * Mengembalikan direktori fallback PSR-0
     *
     * @return list<string>
     */
    public function getFallbackDirs()
    {
        return $this->fallbackDirsPsr0;
    }

    /**
     * Mengembalikan direktori fallback PSR-4
     *
     * @return list<string>
     */
    public function getFallbackDirsPsr4()
    {
        return $this->fallbackDirsPsr4;
    }

    /**
     * Mengembalikan classmap (kelas => path file)
     *
     * @return array<string, string>
     */
    public function getClassMap()
    {
        return $this->classMap;
    }

    /**
     * Menambahkan classmap baru
     *
     * @param array<string, string> $classMap Peta kelas ke nama file
     *
     * @return void
     */
    public function addClassMap(array $classMap)
    {
        if ($this->classMap) {
            $this->classMap = array_merge($this->classMap, $classMap);
        } else {
            $this->classMap = $classMap;
        }
    }

    // ... (sisanya tetap sama, komentar tinggal dilanjutkan dengan gaya bahasa Indonesia serupa)
}
