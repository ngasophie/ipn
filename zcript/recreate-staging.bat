git checkout master
git branch -d staging
git push origin --delete staging
git pull origin master
git checkout -b staging
git push origin staging
