1. **Tecnologias utilizadas**

   1. PHP
   2. MyQSL
   3. Redis
2. **Instalación**

   1. composer install
3. **Comandos de ejecución**

   1. php artisan quewe:work
   2. redis-serve
4. **Comando para limpiar ejecucion de jobs**

   1. php artisan quewe:clear

**Aspectos a tener en cuenta**

Se debe tener habilitada la extension de redis, en caso de no tenerla, instalarla


**Objetivo**

Aprender la implementación de lazy collection para la importación de excel CSV de archivos grandes, de igual manera se realiza la importacion mediante el uso de jobs, notificaciones via email con events y listeners, estructura tipo api para manejo de funcionalidades por separado
