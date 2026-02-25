pipeline {
    agent any
    stages {
        // TAHAP 1: Ambil kode dari GitHub (PENTING!)
        stage('Checkout Kode') {
            steps {
                // Ganti URL ini dengan link GitHub website Anda
                git 'https://github.com/farzaliano/website-imec.git'
            }
        }

        // TAHAP 2: Kirim ke Red Hat
        stage('Deploy & Set Config') {
            steps {
                withCredentials([conjurSecretCredential(credentialsId: 'Password-Conjur', variable: 'SECRET')]) {
                    sshagent(['kunci-redhat']) {
                        // Mengirim semua file (*) yang baru saja ditarik dari GitHub
                        sh 'scp -o StrictHostKeyChecking=no -r * root@172.70.70.80:/var/www/html/imec/'
                        
                        // Set environment dan restart Apache
                        sh "ssh -o StrictHostKeyChecking=no root@172.70.70.80 'echo \"SetEnv DB_PASSWORD ${SECRET}\" > /etc/httpd/conf.d/db_env.conf'"
                        sh "ssh -o StrictHostKeyChecking=no root@172.70.70.80 'systemctl restart httpd'"
                    }
                }
            }
        }
    }
}