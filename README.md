# Dyno Setup

The Dyno app is written in PHP and requires MySQL as the database. This guide will detail the quickest way to get everything running.

## Prerequisites

* An [OpenAPI Key](https://platform.openai.com/) 
* A [Laragon](https://laragon.org/index.html)  installation
    * This will setup a webserver with PHP and MySQL preinstalled

## Laragon Setup
1. Open Laragon
2. Use the "Start All" button to start the webserver and MySQL
3. Right click in the Laragon interface to select the "Quick App" option
4. Click on "Blank"
5. Type in "Dyno" in the project name input. Keep note of the database name that Laragon generates for use later
6. The above steps should allow you to visit http://dyno.test in your browser
7. You may need to manually add the host name to the hosts file if the above step is not working

## Application Setup
1. Extract the application code in the "Dyno" directory. This directory might be located at C:\laragon\www for instance
2. Open the Laragon Terminal and navigate to the "Dyno" directory
3. Run `composer install` to setup the dependencies
4. Run `php artisan openai:install` to create config
5. Run `php app:import-gyms` to import gym data from OpenBeta API (this might take a while and you might want to cancel the command depending on if you want all the data or not)
6. Adjust the .env file to specify database information and OpenAI API keys
7. Run `php artisan migrate` to setup the database
9. The above steps should allow you to visit http://dyno.test in your browser and see the application now loaded
10. Sign up and start using the application
