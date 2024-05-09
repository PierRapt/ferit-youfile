# FERIT - Advanced Web Programming - Project

### Todo

- [ ] Migration of tables
    - [ ] `files` (`id`, `name`, `description`, `link`,  `Upload_date`, `nb_download`, `comments_xml`)
    - [ ] `users` (`description`, `nb_followers`)
    - [ ] Create relations between tables (a file has one owner, a user can download many files, a user can follow many user)
- [ ] Upload page 
    - [ ] Create a script that upload a file 
    - [ ] Encrypt the file that will be uploaded
    - [ ] Enter informations
- [ ] Home Page
    - [ ] Display all encrypted files
- [ ] File page
    - [ ] Display file's infos
    - [ ] Download the file
    - [ ] Decrypt the file
- [ ] Edit page
    - [ ] Can change everything
- [ ] User page
    - [ ] Display all files uploaded by the user
    - [ ] Display user's info
    - [ ] Can follow a user
    - [ ] Display all users followed by the user
- [ ] File page
    - [ ] Retrive comments from xml file
    - [ ] Can comment in a xml file
- [ ] Root Page
    - [ ] Buttons Login and Register
- [ ] Multi language
    - [ ] English
    - [ ] French
    - [ ] Croatian
    - [ ] Select Language on root page
    - [ ] Select Language on navbar
- [ ] Backup for the db
    - [ ] Create a script that backup the DB
    - [ ] Save the backup in a .txt file
    - [ ] Print correct data in the file
    - [ ] ZIP the .txt file


### In progress

  
### Done

- [x] New Laravel name `youfiles`
- [x] Login and register