pipeline {
    agent any

    stages {
        stage('Deploy & Set Config') {
            steps {
                // Mengambil password dari Conjur
                // Pastikan 'Password-Conjur' adalah ID yang Anda buat di Credentials Jenkins
                withCredentials([conjurSecretCredential(credentialsId: 'Password-Conjur', variable: 'SECRET_DB_PASS')]) {
                    
                    // Menggunakan kunci SSH untuk masuk ke Red Hat
                    sshagent(['kunci-redhat']) {
                        
                        // 1. Kirim semua file website ke folder imec di Red Hat
                        // Menambahkan -o StrictHostKeyChecking=no agar Jenkins tidak minta konfirmasi manual
                        sh 'scp -o StrictHostKeyChecking=no -r * root@172.70.70.80:/var/www/html/imec/'
                        
                        // 2. Tulis password dari Conjur ke konfigurasi Apache di Red Hat
                        // Gunakan petik dua (") agar variabel ${SECRET_DB_PASS} bisa terbaca
                        sh "ssh -o StrictHostKeyChecking=no root@172.70.70.80 'echo \"SetEnv DB_PASSWORD ${SECRET_DB_PASS}\" > /etc/httpd/conf.d/db_env.conf'"
                        
                        // 3. Restart Apache agar konfigurasi baru (SetEnv) aktif
                        sh "ssh -o StrictHostKeyChecking=no root@172.70.70.80 'systemctl restart httpd'"
                    }
                }
            }
        }
    }
}