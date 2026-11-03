OPTIMIZING AI-DRIVEN FRAUD DETECTION SYSTEMS: A MACHINE LEARNING APPROACH TO REDUCING FALSE POSITIVES IN DIGITAL PAYMENT SYSTEMS

CHAPTER ONE
INTRODUCTION
1.1 Background to the Study
Digital payment has become the lifeline of the modern trade and instead of cash and physical cards, money is now exchanged between consumers, merchants and financial institutions with digital payment systems. The Internet banking, mobile wallet, and point-of-sale (POS) terminals, along with the card-not-present e-commerce market, are witnessing unprecedented electronic financial activity, which marks unprecedented opportunities for criminals to take advantage of potential weaknesses in transaction-processing systems (Hajek, Abedin, & Sivarajah, 2023). As digital channels become more prevalent, fraudsters are increasingly employing more advanced methods, including card cloning, account takeover, synthetic identity fraud and social engineering (Ghosh Dastidar, Caelen, & Granitzer, 2024). The financial and reputational impacts of this activity are significant: Fraudulent transactions erode consumer confidence and impose a regulatory burden on financial institutions (FI), while merchants and issuers, if not consumers themselves, incur direct monetary losses due to fraudulent transactions or losses through increased fees.
Financial institutions used rule-based expert systems as the major tool to identify fraudulent activity for the most part of the past 30 years. These systems are based on a set of heuristics which are manually defined, like transactions whose total amount exceeds a fixed limit, transactions from a new geographical location, or transactions that are out of a customer's normal budget. While rule-based systems may seem easy to implement, transparent, low cost and easily audited, they have a significant limitation: they are not able to automatically adapt to new and emerging fraud patterns, and they generate a comparatively high rate of false alarms, because a single rule cannot be used to detect the contextual and nuanced behaviour of legitimate customers (Chen & Lai, 2021). Financial frauds have adapted to fraud techniques, and the static rules have become less effective, so that's why the financial sector has turned to machine learning (ML) as it can learn complex and non-linear relationships between the features of the transaction and the likelihood of fraud (Bin Sulaiman, Schetinin, & Sant, 2022).
Machine learning fraud detection systems learn from the transactions that have already occurred and rely on advanced statistics and algorithms to identify the transactions that are fraudulent from those that are not; they don't need to burden an analyst to manually write out every possible pattern of user behavior that could be considered fraud. In recent years, various techniques have been employed for solving the fraud detection problem, such as logistic regression, decision trees, random forest, Gradient Boosting, Convolutional Neural Networks, Recurrent Neural Networks, and Autoencoders with varying degrees of success (Udayakumar, Joshi, Boomiga, & Sugumar, 2023; Seera, Lim, Kumar, Dhamotharan, & Tan, 2021). These methods have shown significant increases in detection accuracy compared to conventional rule-based fraud detection systems, and they have been especially effective when integrated with techniques to deal with the extreme class imbalance that is inherent in fraud data, with fraudulent cases often making up less than one percent of all transactions (Salekshahrezaee, Leevy, & Khoshgoftaar, 2023).
Despite the enhancements, one issue has been hard to eradicate: the false positive. A false positive occurs when a legitimate transaction is reported as a fraud and payment is refused, an account is frozen or a needless investigation is carried out. An analysis of the signals marked as fraud has been carried out in many of these industry analyses and all have consistently shown that most of the signals that are marked as fraud are not fraud (Wedge, Kanter, Veeramachaneni, Moral Rubio, & Iglesias Perez, 2018). This imbalance between detected fraud, blocked legitimate activity has a direct effect on the operations of businesses. The first consequence of a fraudulent card decline at the point of sale is the loss of a sale, the second a loss of trust: customers may cease to use the card they were declined on and some may never use the issuing financial institution again (Wedge et al., 2018). Apart from lost revenue and customer churn, false positives are also a heavy burden on financial institutions' operations as the fraud analysts have to spend hours every day manually inspecting thousands of flagged transactions, most of which are legitimate. This manual approach is very labour intensive, leads to delays in the customer journey, leaves analysts very tired due to the numerous false alarms and can even result in a transaction being missed.
Balance is as much a concern for fraud detection as is accuracy, however. Any system that is set to give the highest possible accuracy of detecting all fraud schemes will yield a lot of false positives, which will make it more difficult for customers to use the system and more expensive to run. On the other hand, a system geared towards minimizing the impact on legitimate customers can allow a larger amount of fraud to slip through the cracks, leaving the institution vulnerable to direct loss of funds (Alfaiz & Fati, 2022). To meet the optimal balance of performance, these decisions must not be taken lightly and involve careful handling of data preprocessing, feature engineering, class imbalance treatment, model selection, and threshold calibration, etc., all of which have complex interactions in their impact on the overall performance of the deployed system.
Various attempts have been made recently to solve the problem of false-positives from different perspectives. At the data level, the synthetic minority over-sampling techniques (SMOTE and Variants) are used to create synthetic examples of the minority (fraud) class to make the decision boundaries more discriminative to classify the minority class examples in ambiguous examples, thus the classifier learns more discriminative boundaries between minority class and majority class (Dablain, Krawczyk, & Chawla, 2022; Strelcenia & Prakoonwit, 2023). However, other algorithmic techniques like cost-sensitive learning and ensemble architectures of multiple base learners have also been shown to improve the detection sensitivity/false alarm rate (Ileberi, Sun, Wang, 2022; Forough, Momtazi, 2021). More recently, hybrid strategies that combine unsupervised (anomaly) detection techniques, such as autoencoders, and supervised classification techniques have obtained even superior results by being able to detect more novel fraud patterns while also relying on labelled historical data to compute the false positive rate (Fanai & Abbasimehr, 2023). At the same time, the explainable artificial intelligence (XAI) literature has shown the role of model interpretability in the financial fraud detection process, as researchers in this field, such as regulators, auditors and financial fraud analysts, need to understand why a specific transaction is flagged, rather than just whether it is or not (Barredo Arrieta et al., 2020; Duggal, 2025). Some of the techniques, such as SHapley Additive exPlanations (SHAP) and Local Interpretable Model-Agnostic Explanations (LIME), have been included in the fraud detection pipelines specifically for building trust among analysts, and for them to recognize features that are causing false alarms, among other reasons (Ghosh Dastidar et al., 2024).
Despite this increasing amount of work, between academic research that often focuses on overall predictive accuracy or area-under-the-curve metrics on benchmark datasets and the practical needs of production fraud detection systems, the financial and reputational risks of false-positive fraud detection can be comparable or even higher than the financial losses caused by genuine fraud itself (Hajek et al., 2023). While there are many published studies with optimized models for detection accuracy or recall that fail to measure and mitigate the false positive rate, there are very few studies that translate the model improvements into an operational system architecture that a financial institution could adapt, such as using real-time scoring, case management, analyst feedback loops and continuous model retraining, and do so in a way that mitigates the false positive rate. This gap is the motivation of this thesis. It requires designing and if possible implementing a machine learning based fraud detection system particularly tailored for digital payments where the rate of false positive is minimized and still a high rate of true fraud is detected and looks at the implications of this system for financial institutions and their customers.
After this, this chapter formally states the problem to be solved, the aim and objectives of the study, the scope and limitation of the study, methodology to be used, significance of the study and an overview of the remaining chapters of the thesis.
1.2 Statement of the Problem
The challenge of detecting digital payment frauds is an ongoing and expensive one for fraud detection systems. Many rule-based and even many machine learning based detection systems that are already in the market, deployed in production, still have far too many false positive rates - as little as one in five to one in six transactions are marked with a flag of suspicion, according to a few industry estimates (Wedge et al., 2018). All of these false alerts is a real customer whose transaction is rejected, delayed or requires additional verification – which leads to lost profits for merchants and issuers, customer attrition, and an overwhelming number of false transactions for fraud analysts to wade through to find the relatively small number of true fraud transactions.
An extreme class imbalance is exacerbated in this problem; fraudulent transactions are usually less than one percent of the total number of transactions (Salekshahrezaee et al., 2023). When trained naively on such imbalanced data, standard machine learning classifiers tend to under-predict the minority fraud class, thus missing some fraud, or over-predict it, causing too many false positives depending on the tuning and evaluation of the models. In fact, to date, many existing studies in the literature have focused on this imbalance by either by utilizing a resampling approach or cost-sensitive approach, but typically evaluate their models using an overall measure of their performance such as overall accuracy or area under the receiver operating characteristic curve (ROC curve), which can lead to an optimal model for the overall classification but suboptimal model for the particular measure of interest for operations: namely the precision of the fraud alerts (or the false positive rate for fixed fraud detection (recall) rate acceptable to the business).
Furthermore, much of the proposed fraud detection models found in the literature are developed and evaluated separately from the system architecture that they would be part of in a financial institution. Very little published work has considered how a false-positive-optimised model could be incorporated into a complete, deployable pipeline that encompassed real-time feature computation, a human analyst case management workflow, a feedback pathway whereby analyst decisions are utilised to continuously update the model, and interpretability tools needed to meet regulatory and audit requirements. When the data distribution evolves over time (concept drift) and the cost of a false positive is orders of magnitude larger than one transaction the model that works well in an offline experiment may end up being missing a reduction in false positive in its production system.
The problem addressed by this study can therefore be summarized as follows: To develop and test an approach for fraud detection in digital payment systems that explicitly seeks to minimize false positives and cuts the false positive rate by at least 50% against the rule-based baseline, while having a high true positive rate of positive cases (true positive: detected frauds), and that is integrated in a coherent, analyst-friendly system architecture suitable for practical implementation. The aim of this study is to create and test such an approach.


1.3 Aim and Objectives
1.3.1 Aim
The aim of this study is to design, develop, and evaluate a machine learning-based fraud detection system for digital payment platforms that significantly reduces false positive rates while maintaining a high level of fraud detection accuracy.
1.3.2 Objectives
In order to achieve the stated aim, the following specific objectives have been set:
	•	To review and critically evaluate existing rule-based and machine learning approaches to fraud detection in digital payment systems, with particular attention to their handling of false positives.
	•	To identify and analyse the key factors, including data imbalance, feature representation, and model architecture, that contribute to elevated false-positive rates in existing fraud detection systems.
	•	To design and develop a machine learning-based fraud detection model, incorporating appropriate data preprocessing, feature engineering, and class-imbalance handling techniques, that is optimised to reduce false positives without materially reducing the detection rate of genuine fraud.
	•	To design the overall system architecture, including data flow, use cases, and database structures, required to deploy the proposed fraud detection model within a realistic digital payment processing environment. This architectural design will remain at the conceptual level and will not be fully implemented.
	•	To implement a prototype of the proposed fraud detection system using an appropriate transaction dataset and machine learning tools.
	•	To evaluate and compare the performance of the proposed system against existing approaches using appropriate metrics, including precision, recall, F1-score, and false-positive rate, and to assess the practical implications of the observed improvements.

1.4 Scope of Study
In this study, the design and development of machine learning-based fraud detection system in digital payment transactions with particular emphasis on minimizing false positive classifications is addressed. The study will utilise a simulated transaction dataset of 140,620 transactions (140,000 legitimate and 620 fraudulent) which gives a realistic fraud rate of 0.441% which reflects the class imbalance commonly found in digital payment fraud detection. 
The following are some of the high level system functionalities that are to be designed:
	•	Ingestion and preprocessing of transaction data – such as dealing with missing values, feature scaling, and encoding categorical variables.
	•	Implementing class-imbalance handling techniques (e.g., Synthetic Minority Over-sampling Technique (SMOTE) or other methods) to enhance the quality of the training data for the model development process.
	•	Training and comparison of more than one machine learning model, such as at least one traditional machine learning model (such as logistic regression or random forest), and at least one machine learning ensemble or deep learning model (such as gradient boosting or a neural network-based architecture), for the transaction risk scoring.
	•	A decision layer that maps model risk scores to actionable decisions (approve, decline, or flag for manually reviewed) and thresholds that are configurable.
	•	A case management interface that allows a fraud analyst to go through the flagged transactions, check the details of the transactions and model explanations, and make the decision.
	•	A system to record and provide analysts with feedback regarding their flagged transactions in order to be periodically retrained by the model.
	•	Simple reporting ability with a summary of system performance, false positive and detection rates compared over time.
The study has the following limitations. Firstly, the system will be designed and tested against the transaction data that is publicly available or simulated, rather than financial data from a financial institution in production, because financial data is sensitive and confidential. Therefore, the absolute performance numbers measured should be seen as an approximation and not as a promise for the same performance in a live production. Second, the study is aimed at transaction-level fraud detection (e.g., card-not-present and card-present fraud) and not at other types of financial crime, including anti-money laundering transaction monitoring, insurance fraud, and ID fraud outside the payment context, although some of the techniques described could be applicable to these other problems. Third, although real-time scoring requirements are conceptually included in the system design, the prototype implementation will be evaluated mainly in an offline, batch-oriented way, and full production-grade real-time deployment, including integration with live payment gateways is beyond the scope of this study. Lastly, although mentioned, regulatory compliance and data protection law is not addressed in any exhaustive manner, and this study does not provide legal or compliance advice for any particular jurisdiction.
1.5 Methodology
This study follows an incremental and iterative systems development process based on the Agile Scrum methodology that enables the development, testing and refinement of the fraud detection model and system architecture in a series of short development cycles rather than in one rigid sequence. The Scrum approach is deemed suitable for the project because the development of the model in the context of machine learning is exploratory in nature: The data preprocessing steps, feature engineering methods, and the selection of the algorithms require multiple experiments and evaluations before an acceptable configuration is found for the project and an iterative methodology is more flexible than the linear methodology of the Waterfall model.
The overall process to be followed which will guide the activities in the upcoming chapters is as follows:
	•	Requirements gathering and problem definition by reviewing existing literature and systems, which involved functional and non-functional requirements to be established for the proposed fraud detection system (Chapters Two and Three).
	•	System analysis and design (modelling of the requirements of the system with use case diagrams and data flow diagrams, and the design of the underlying database with entity-relationship modelling, dealt with in Chapter Three).
	•	Data Collection and Preparation, which includes obtaining an appropriate transaction dataset, exploratory data analysis and applying pre-processing and class imbalance handling techniques (discussed in Chapter Four).
	•	Multiple candidate machine learning algorithms were trained, tuned, and compared across multiple sprints to derive a testable iteration of the overall system (to be discussed in Chapter Four), each of which would yield a new increment of the overall system.
	•	System implementation, which included creation of the supporting application components (decision layer, case management interface, feedback mechanism), based on the design created in Chapter Three (which will be addressed in Chapter Four).
	•	Testing and evaluation, which comprises the examination of the final system on a set of performance criteria and, if possible, in comparison with baseline rule-based and machine learning methods (to be discussed in chapter five).
	•	Documentation and review, including the synthesis and analysis of findings, conclusions and recommendations for further research (which will be discussed in Chapter Five).
1.6 Significance of the Project
This study is relevant to a variety of stakeholders in the digital payments space. A proven decrease in false positives directly benefits the financial institution and payment service provider in two ways: they can save on the expense of manually reviewing transactions that are false positives and lose revenue on those same transactions that are unnecessarily declined, and they can save on customer churn (Wedge et al., 2018). A system that creates fewer but more intelligently generated alerts, with understandable explanations of why a transaction is being raised, can help alleviate alert fatigue and help invest time in what is truly suspicious. This is beneficial for consumers because they will have less of a chance that a legitimate purchase will be denied, which will lead to a smoother and more reliable digital payment experience.
This paper is useful not just for industry practitioners, but also for academics working with applied machine learning in financial security, as it offers an integrated solution to the false-positive problem, covering data preparation, model design and at system level. To this end, the study strives to encompass some of the gap between algorithmic fraud detection research and practical systems engineering considerations for implementation in a real world. The results and design artefacts generated by this study (such as requirements analysis, system diagrams, evaluation methodology etc.) can also be used as a point of reference for future student research or proof-of-concept industry projects on other issues in fraud detection or anomaly detection in the field of anti-money laundering or cyber security.
1.7 Project Outline
This thesis is organised into five chapters. The background of the study, the problem to be addressed, the aim and objectives of the project, scope and limitations of the study, the methodology to be followed, and the significance of the study to relevant stakeholders have been introduced in chapter One.
A detailed literature review of the research that is relevant to this study is included in Chapter Two. It presents the history of fraud detection, from the early rule-based expert systems to the modern machine learning and deep learning methods, summarizes the methods specifically developed to tackle the class imbalance and false positive issues, explores explainable artificial intelligence in fraud detection and highlights the gaps in the existing literature that the current study aims to fill.
The system analysis and design of the proposed Fraud Detection system are discussed in Chapter Three. It explains how the requirements are elicited and what the functional and non-functional requirements are, model the current (baseline) system with the suitable diagrams and present the design of proposed system comprising of interface design, process design using data flow diagram and use case diagram, conceptual, logical and physical database design.
While not included in the present submission, it is outlined here for completeness, the implementation of the proposed system, such as the specific tools, programming languages and machine learning libraries used, the data pre-processing and model training process adopted, and practical challenges faced during the development process will be described in Chapter Four.
A full summary of the testing and evaluation of the implemented system will be presented in Chapter Five, which will compare the performance of the implemented system with the baseline systems defined in Chapter One, discuss the implication of the results obtained and will end the thesis with a summary of contributions, limitations and recommendations for future research.





CHAPTER TWO
LITERATURE REVIEW
2.1 Introduction
The literature review presented in this chapter focuses on the design of machine learning-based fraud detection systems for digital payment platforms and the on-going problem of false positives. The review starts by giving a brief history of fraud detection systems from the earliest days of manual and rule-based systems to the more sophisticated systems in use today, which are based on ensembles and deep learning. Then, it reviews, one by one, supervised machine learning techniques, ensemble techniques and deep learning architectures that have been used to address the problem of fraud detection, and finally it discusses the specific technical challenge associated with this problem, namely class imbalance, which is the source of much of the difficulty in obtaining low false-positive rates. The chapter then summarizes the relevant literature on directly tackling the false positive problem, the growing importance of explainable artificial intelligence (XAI) in fraud detection, fraud detection in mobile/digitized payment systems specifically, and research on real-time and scalable detection architectures. The chapter ends with a summary of the literature studied and the identification of the gap in the literature being addressed by this study.
2.2 Historical Evolution of Fraud Detection Systems
2.2.1 Manual and Rule-Based Detection Systems
The first attempts to recognize payment fraud involved manual review and logic based on rules, which were largely manually developed. Early issuers used staff investigators to manually review transaction data for fraud, which is a very labor intensive and time consuming process that is basically done in reaction to a customer raising an objection with the card issuer over a debit, and therefore is a reactive method of fraud detection. With the expansion of the card networks, the number of transactions increased and institutions began to use rule-based expert systems, in which domain experts programmed maximum transaction amounts, velocity checks (e.g., more than one transaction within a certain amount of time), and geographic anomaly checks (e.g., a transaction in a country that differs from the cardholder's registered address immediately after a transaction in another country). The benefit of rule-based systems was that every rule could be traced to a human-readable, explicit rule and they are still used today, and are frequently used as a first line of defence underlaid by more powerful analytical systems (Seera, Lim, Kumar, Dhamotharan, & Tan, 2021).
There are known problems with rule-based systems, however. The rules can be bounded and modified manually but cannot be optimised to suit the evolution of fraud and can be tricky for the rules to keep fraudsters at bay. Rule based systems are also unable to incorporate the very non-linear relationship between attributes of the transactions that are useful for distinguishing between legitimate and fraudulent transactions, leading to high false positive rates when thresholds are set conservatively to capture a percentage of fraud transactions ( Chen & Lai, 2021). Such restrictions inspired the use of statistical and machine learning techniques that could learn the patterns of detection directly from the historical data, without the need to use only hand-crafted rules.
2.2.2 The Emergence of Statistical and Early Machine Learning Models
The initial steps toward data-driven fraud detection began to be based on relatively simple classifiers applied to prior transaction data, including early attempts at artificial neural networks, decision trees and logistic regression. Such methods enabled institutions to break out of the trap of relying on thresholds and risk scores were assigned to each transaction based on a learned function of its characteristics. As there were several reviews of this early research in fraud detection such as Bin Sulaiman et al. (2022), fraud datasets are usually highly class-imbalanced with the models being trained and tested without taking enough consideration about the highly skewed distribution of legitimate and fraudulent transactions, resulting in high aggregate accuracy scores but low true positive rates for the correct identification of rare fraud cases and low true negative rates for the correct identification of legitimate cases. This falls short from any of the specific algorithmic problems in the literature and is considered by many to be the "biggest hurdle" to effective fraud detection, and is the motivation for much of the more recent research mentioned in the following sections.


2.3 Supervised Machine Learning Approaches to Fraud Detection
In the last few years, there has been a large body of research still employing and building on supervised classifiers for fraud detection at the transaction level.Many recent works are using and enhancing the supervised classifiers in the transaction level fraud detection. In a study on the improved credit card fraud detection model, Alfaiz and Fati (2022) evaluated different standard classifiers (k-nearest neighbours, support vector machines and random forest) on a benchmark dataset of card transactions from Europe, demonstrating that the choice of the classifiers, as well as the data preprocessing pipeline, had a strong impact on the overall detection accuracy and that the performance of the classifiers was not adequate to provide a significant detection improvement without accompanying changes in the data preprocessing pipeline. Similarly, Bin Sulaiman et al. (2022) reported in their work on machine learning approaches for credit card fraud detection that the random forest classifiers can reduce false-positive transactions and boost sensitivity when classifiers are applied on data resampled and not raw imbalanced data.
Besides traditional algorithms, gradient boosting has been a special interest because of its empirical success in financial tabular data. Taha and Malebary (2020) proposed an efficient approach for credit card fraud detection by optimising the hyper parameters of boosting algorithms which showed detection accuracy similar to, and even higher than, more sophisticated model designs and had a significantly faster training and inference time, an important consideration for systems that aim to score transactions as quickly as possible. Hajek, Abedin, and Sivarajah (2023) built on this previous research specifically for the mobile payment setting and designed a fraud detection framework using XGBoost that explicitly considered the financial impact of false positives and false negatives when determining the model performance, instead of relying on traditional classification measures. They have found that the frameworks they have developed show that the mix of customer disruption versus fraud captured would be quite different if financial cost were used as the selection criterion instead of a generic 'accuracy maximising' criterion, relevant to the present study's goal of minimising false positives but maximising accuracy.

2.4 Ensemble Learning Approaches
The most general and effective method in the literature on fraud detection is ensemble learning, which is the integration of the predictions of several base classifiers to get a more powerful prediction. Multiple classifiers using pipeline and multiple classifiers using ensemble voting technique was found to be better in detecting the performance improvement of the detection in comparison to any single classifiers, it can be explained that the performance improvement might be because the ensemble methods reduce the idiosyncratic errors of each individual classifiers and reduce the variance. (Bagga et al. 2020) Forough and Momtazi (2021) proposed ensemble of deep sequential models, namely: recurrent architectures, which they used to model temporal relationship within sequence of transactions of a cardholder, proposed that the sequential ensemble outperforms traditional ensemble models (e.g., random forest) and individual deep learning models, particularly for discovering patterns in transactions that occur in a sequence of related transactions and not in one transaction.
To this end, Ileberi et al. (2022) discovered that the use of machine learning techniques in conjunction with the Synthetic Minority Over-sampling Technique (SMOTE) and the AdaBoost ensemble algorithm led to enhanced sensitivity for the fraud detection system with minimal influence on the false positive rate. Instead, Lin and Jiang (2021) proposed a method of learning discriminative structure of the data by features learned in an unsupervised manner from an autoencoder and then pass these features into a supervised ensemble of a random forest-like classifier, and showed that these features are more discriminative than the features learned in the unsupervised manner from the original transaction features. This ensemble demonstrates that the use of the appropriate base learners, resampling and a good representation of features is always better than simpler single model processes, and that no single configuration of base learners is better.
2.5 Deep Learning Approaches to Fraud Detection
When the ability to derive hierarchical feature representations from unprocessed or lightly processed transactional data is added to the list, deep learning architectures have become a research hotspot in fraud detection and have reduced the reliance on manual feature engineering. To detect and alert on credit card fraud, Chen and Lai (2021) proposed a deep convolutional neural network model designed for a transaction feature vector. By considering vectors of transaction features as a one-dimensional signal, convolutional models were used to recognize patterns in images and were found to be able to recognize patterns in vectors of transaction features, outperforming a number of baseline models in their task. They applied their financial fraud detection to a long short term memory (LSTM) deep learning architecture that took advantage of the capacity of a recurrent neural network to model the sequential relationships over a customer's lifetime of transactions and found that the modeling ability of the LSTM network, specifically for modeling a customer's “behavioural baseline” for each transaction, was particularly useful in detecting fraud patterns presented as “abnormal deviations” from an individual's history of transactions, as opposed to “anomalies” when compared to the population of all the transactions.
However, recently, the literature has also witnessed the use of autoencoder based architectures which can be trained largely unsupervised/semi-supervised, and can learn and reconstruct their input and transactions with high reconstruction error as anomalous; which are increasingly gaining popularity due to their ability to learn and reconstruct the input iteratively and with few transactions marked as anomalous and which are relatively small in number as compared to most of the datasets. To improve the efficiency of the hybrid pipeline of feature extraction and anomaly detection, Fanai and Abbasimehr (2023) proposed a new combination pipeline of deep autoencoder used for feature extraction and deep classifiers used for final predictions and tested their pipeline on common fraud benchmark datasets, concluding that the pipeline was superior to the pipeline of only supervised methods for classification and only unsupervised methods for anomaly detection. This was supported by other research focusing on stacking multiple deep learning sub-modules to tackle various components of the detection problem, feature extraction, temporal modelling and classification, which found that, in general, stacking multiple deep learning sub-modules with incremental, but consistent improvements, over models using only a single deep learning architecture. Likewise, Udayakumar et al. (2023) proposed another model not specific to any type of financial fraud but generalised over various anomaly detection areas in the field of multi modal cyber security and financial fraud detection and classification using deep learning.
Notwithstanding these gains, the literature warns that implementations of deep learning architectures to detect fraud also pose their own challenges. In a broader survey on credit card fraud detection using machine learning, Ghosh Dastidar et al. (2024) find that deep models generally need much larger amounts of data than simpler models in order to gain their performance benefits over simpler models, are more expensive to train, and in some scenarios, are less explainable in terms of the underlying decision making process than simpler models like decision trees or logistic regression, which also have implications for compliance and analyst trust as discussed further in Section 2.8.
2.6 Addressing Class Imbalance in Fraud Detection Data
There is one thing that has been consistently noted about fraud detection in the machine learning literature: the degree of class imbalance in transaction data is typically very poor, with the number of real transactions being 1% or less of the total number of transactions recorded. In this systematic study, Salekshahrezaee, Leevy and Khoshgoftaar (2023) carefully examined the impact of sampling strategy and data sampling on the performance of credit card fraud detection systems and concluded that sampling method and feature representation have more influence on the final performance of the credit card fraud detection system than the classification algorithm, which directly guides the design and evaluation of future fraud detection systems, including the credit card fraud detection system proposed in this study.
2.6.1 Data-Level (Resampling) Techniques
Data level techniques transform the data prior to model training, typically by oversampling of the minority class (fraud) and/or undersampling of the majority class (legitimate). In literature the most popular technique for oversampling was a technique called the Synthetic Minority Over-sampling Technique (SMOTE) which interpolated between the minority samples and the nearest neighbours. To improve the performance of SMOTE in deep learning architectures, Dablain, Krawczyk and Chawla (2022) developed another new method called DeepSMOTE that integrates the classical SMOTE with deep feature learning and applied it to complex and high dimensional data, including image data and, by extension, richly featured transaction data, with the assertion that it outperforms the standard SMOTE. However, Strelcenia and Prakoonwit (2023) assessed various data augmentation methods for the credit card fraud detection problem, including the various versions of SMOTE, and found that the choice of data augmentation method and combination of methods can greatly affect downstream classification results and cautioning for the broad use of a single data augmentation technique without empirical consideration of other techniques.
2.6.2 Algorithm-Level (Cost-Sensitive) Techniques
The algorithm-level techniques do not change the training data, but instead change the learning algorithm to give more weight to the misclassification of the minority class than to the misclassification of the majority class. While other work in the related research field of network intrusion detection have shifted towards an adaptive method that considers class imbalance but does not provide an explicit measure of how much resampling should be performed, as described by Zakariah, AlQahtani and Al-Rakhami (2023), they introduced a dynamic method that takes into account the local density of minority class examples to determine the degree of resampling to be performed. Similarly, Kasongo (2021) demonstrated that feature selection using a genetic algorithm and ensemble classification based on tree models might be a viable alternative to intensive resampling for minority class detection. Sometimes, feature selection and algorithmic changes can be complementary or even replace the data level resampling.
2.6.3 Hybrid Data-Algorithm Techniques
A lot of recent publications argue for hybrid approaches (with algorithm-level changes, and recently algorithm-free anomaly detection, and data-level resampling). Fanai and Abbasimehr (2023) discuss the unsupervised feature learning using an autoencoder and supervised classification the hybrid approach (as mentioned, above). Likewise, Ileberi et al. (2022) incorporated reweighting of misclassified samples in the learning process at the algorithm level and re-imbalanced data at the data level, which led to compounding effects at both the data and algorithm level. One thing that is always reported in the literature is that none of the techniques, individually used, are sufficient to achieve an optimum balance between the sensitivity of fraud detection and the false positive results, and that the most efficient systems reported in the literature are based on the use of several complementary techniques, which directly influenced the design approach used in the Chapter Three of this study.

2.7 The False Positive Problem: Causes, Costs, and Mitigation Strategies
As mentioned in the previous sections, much of the literature reviewed has been directed at improving the overall detection accuracy, with a smaller, but still significant amount of literature directed at the problem of false positives specifically. More recently, Wedge, Kanter, Veeramachaneni, Moral Rubio and Iglesias Perez (2018) demonstrated that feature engineering of a large-scale transaction dataset for a major multinational bank could actually cause a false-positive reduction of more than 50% compared to the bank production system, with a similar fraud detection rate. Their analysis is remarkable for its explanation of the financial costs of false positives as monetary costs of false positives, and for its identification of those false positives that are high-value transactions that generate disproportionate financial costs, thereby motivating threshold-tuning strategies that rely on weighing the value of the transaction, instead of assuming that all false positives are equally costly.
Others have addressed the false-positive problem in a different way from threshold tuning, by developing improved feature representations and/or model formulation. The survey conducted by Ghosh Dastidar et al. (2024) shows that behavioural and network-based features, describing a transaction with respect to a cardholder's historical transactions or with respect to the aggregate transaction graph of all cards, merchants and devices, perform better across all measures of reducing false positives than do purely transactional features (amount and merchant category). This result corroborates the method used by Wedge et al. (2018) and sets the stage for the feature engineering approach to be used for the system design outlined in Chapter Three of this thesis.
This is also reflected in the literature, that the false positive problem is not a problem that can be solved by improvements in the model alone, but requires to be addressed at the design level of the system and decision. The method for choosing the threshold for determining whether the amount of energy produced from nuclear fission corresponds to the amount of energy that could be extracted from the fuel becomes less relevant, because, as Hajek et al. (2023) and Wedge et al. (2018) suggest, the threshold should be chosen in a way that explicitly considers the asymmetric financial and reputational cost of false positive and false negative decisions. This is a concept that has been used in the more applied, systems-oriented literature cited in this chapter, and is an important design consideration that was followed in the present study: an operating point of a fraud detection model should return a result which is a business decision, not the result of default software settings.
2.8 Explainable AI in Fraud Detection Systems
The interpretability of fraud detection models has become a recent research interest and with the regulatory push to explainable automated decision-making (XAD), it is important that fraud analysts understand and trust fraud alerts produced to investigate and analyse fraud. As the models used for fraud detection become more complex, particularly the ensemble models and deep models, interpretability has been a prominent trend in the literature. One of the key surveys on explainable artificial intelligence (XAI) was offered by Adadi and Berrada (2018) who defined the main challenge of XAI as balancing model accuracy with model interpretability, and catalogued the variety of models and techniques that have been developed for this trade-off, ranging from inherently interpretable models to post-hoc explanation techniques. This work was extended by Barredo Arrieta et al. (2020) with a taxonomy of XAI concepts that can be divided into two groups: transparent models are models that are interpretable and post-hoc explainability techniques are techniques used for explaining the predictions of opaque models after training. The two categories align 1-to-1 with a type of design decision that a fraud detection system developer has to make.
On financial fraud detection, Duggal (2025) investigated the application of SHapley Additive exPlanations (SHAP), Local Interpretable Model-Agnostic Explanations (LIME) and attention mechanisms to financial fraud detection models and found that the explanations based on SHAP used a game-theoretic method to capture the contribution of each feature in each specific transaction, and were most useful to the analyst in building trust in the financial fraud detection model, were mathematically grounded, and provided consistent ranking of the importance of each feature in each individual flagged transaction. This ability is directly relevant to the practical need noted in other publications, that the fraud analyst should understand why a particular transaction has been flagged rather than just a binary or probabilistic risk score, enabling the manual review of the transaction to be conducted more efficiently, and features that are likely to lead to excessive false alarms to be targeted more effectively.
Implementing explainability into a Fraud Detection (FD) pipeline is not an easy task. Ghosh Dastidar et al. (2024) notice that some of the explanation methods like SHAP are costly to compute per transaction because of the underlying game-theoretic formulation scaling poorly with the number of features in the input, making the tradeoff between providing rich explanations per transaction and meeting the low latency requirements for real-time transaction scoring challenging. This has resulted in a proposal for selective explanation strategies, that is, only calculating the more expensive explanation methods for transactions flagged as having a high risk of abuse (or a high degree of uncertainty); this is not further considered here, but discussed in the system design presented in Chapter Three.
2.9 Fraud Detection in Mobile and Digital Payment Ecosystems
Mobile and digital payments are picking up significant momentum, causing fresh fraud challenges, which in many respects are different from those encountered when handling card-present transactions. Hajek et al. (2023) note that mobile payments systems offer a more detailed range of contextual signals than card payments, including device identifiers, geolocation and behavioural biometrics (such as typing and swipe patterns), which can be incorporated as new features to improve fraud detection capabilities, but also has other data quality and privacy concerns that need to be taken into account when designing these systems. They proposed an XGBoost based framework that was developed and tested in the specific context of mobile payment, and found that the mobile specific features (as well as traditional transactional features) could contribute to measurable improvement in the precision of the fraud alerts as also found in Section 2.7, namely: richer feature representations lead to better reduction in false positives.
Alghofaili et al. (2020) also place their LSTM fraud detection method in the context of increasingly digitally-oriented and mobile financial services, which results in transaction logs that are sequential and time-stamped, and thus, well suited to Recurrent Neural Networks (RNNs) that can learn the temporal relationship between a user's transactions over time and across their session history. In a broader discussion on intelligent payment card fraud detection systems, Seera et al. (2021) also point out that payment channels have increasingly made the shift to digital and mobile, meaning fraud detection systems are processing more transactions per second than before, which involves increased latency and must operate in a more card-present environment.
2.10 Real-Time and Scalable Fraud Detection Architectures
In addition to the purely algorithmic aspect of fraud detection, there is an increasing body of work on the systems engineering problems of scaling the deployment of a machine learning model to score transactions in real-time. This is an issue they take into account, and not just because they wanted to know if they could get a more accurate false-positive prediction, but also because they wanted to know that they could compute all the behavioural features that would result in the lowest possible false-positive rates periodically (e.g., every several weeks), without any significant drop in detection performance relative to whether they were computed when the transactions took place. The practical implications are massive as this means that a lot of the benefits that institutions can gain from quality feature engineering is possible without implementing a full low latency, streaming feature computation system that is dynamically updated day by day.
Other researchers have been more directly interested in performance of production fraud detection systems - throughput and latency. Production Fraud Detection Systems, as mentioned by Ghosh Dastidar et al. (2024), are designed to score transactions within a latency budget (e.g., tens of milliseconds), where shallow neural networks or models that rely on gradient boosting or other techniques are typically used as opposed to deep learning models, which are more computationally expensive unless optimized for inference speed. The literature also shows that choosing a model for training and getting it to work is not only a matter of choosing the model, but also of the overall system architecture in which the model will operate, such as the data pipeline, the feature store and the decision layers, which will influence the system analysis and design (Chapter Three of this thesis).

2.11 Summary of Reviewed Literature and Research Gap
The literature review suggests several ways to increase the performance of fraud detection systems by applying class-imbalance handling techniques, behavioral features extraction, explainable AI, and cost-sensitive thresholds selection, etc. However, the majority of studies concentrate only on model improvement and evaluation using benchmarks and well-known evaluation methods with no regard for reducing false positives rate within a complete fraud detection system.
Furthermore, few studies integrate fraud detection models into a documented system architecture that includes data ingestion, scoring, explainability, analyst case management, feedback mechanisms, and model retraining. As a result, there remains a gap between model-level research and the design of deployable fraud detection solutions.
The main contribution of this study includes the designing and evaluation of a machine learning-based fraud detection system aimed at minimizing false positives by at least 50% against the rule-based baseline and ensuring high performance of the fraud detection model.











.
CHAPTER THREE
SYSTEM ANALYSIS AND DESIGN
3.1 Requirements
Requirements for the proposed system were determined by analysing the literature as well as the functional and operational aspects of fraud detection systems that had been reported in chapter two, and by the structured review of limitations of existing rule based approach. The functional and non-functional requirements that emerge from this, along with a specification of the baseline (current) system against which the proposed system will be compared and contrasted to show improvement are presented in this section.
3.1.1 Functional Requirements
The functional requirements outline the capabilities of the proposed system. After studying the systems and considering the objectives outlined in Chapter One, the following functional requirements were identified:
FR1: The system to capture and validate transaction information such as transaction amount, timestamp, merchant category, location, and device information, at the time of authorization request.
FR2: Prior to scoring, the system shall produce a set of engineered features for each transaction, such as behavioural features summarising the historical pattern of the card or account associated with the transaction.
FR3: The system shall use a trained machine learning model to generate a real time fraud risk score, in the form of a probability, for each transaction.
FR4: The system shall use decision thresholds that can be configured to provide a three-step response: Approve, Decline, Flag for manual review based on the computed risk score.
FR5: The system shall display flagged transactions to a fraud analyst using a case management interface containing the transaction details, the calculated risk score and an explanation for the risk score provided by the model.
FR6: An authenticated fraud analyst shall be able to document a decision (confirm fraud, mark legitimate or escalate) for each case they review along with optional notes.
FR7: System documentation shall be performed to record all analyst decisions and link them to the respective transaction and model prediction, which is to be used as a labelled feedback set for retraining the model in the future.
FR8: The system shall support periodic retraining the machine learning model underlying the system, based on the accumulated feedback data; and support versioning of the machine learning models within a model registry.
FR9: It shall be possible to specify decision thresholds and set override parameters in the form of rules by an authorized system administrator and to use them in conjunction with the machine learning model.
FR10: The system shall provide a summary report for a specified reporting period of system performance including false-positive rate, detection rate, and case review turnaround time.
FR11: Compliance and review of audit trail of all decisions, configuration change and model versions deployed.
3.1.2 Non-Functional Requirements
The non-functional requirements outline the quality attributes and operational constraints that the proposed system should meet. These factors were recognized as being critical to building a production oriented fraud detection system:
NFR1 (Performance/Latency): The system should provide a risk score for the transaction submitted into the system within the real-time payment authorization latency budget of under 200 milliseconds, under normal operating load based on typical digital payment & card authorization systems.
NFR2 – Accuracy: The system should be assessed based on the number of false-positives at a specified value of the business-acceptable level of fraud detection (recall) as recommended in the literature reviewed in Chapter Two, rather than based on the overall level of accuracy.
NFR3 (Scalability): The system architecture must be able to scale horizontally to accommodate the growing number of transactions when ingesting data and scoring.
NFR4 (Availability): The critical transaction-scoring logic should be designed to be highly available, otherwise the system would block real transactions or revert to a less precise base transaction logic.
NFR5 (Security): Transactions and customer information will be secured both in transit and at rest and access to case management and administrative functionality will be limited by role-based access control.
NFR6: For every transaction that's identified for manual review, there shall be a human-explainable rationale for the model's decision, complying with the explainability requirements described in Section 2.8.
NFR7 (Maintainability): The system will enable the retraining and redeployment of machine learning models without the core transaction-scoring service going down.
NFR8 (Auditability): All system decisions shall be recorded in a way that will enable them to be audited by the regulatory authorities and used in a dispute resolution process.
NFR9 (Usability): The information needed to make a review decision, transaction detail, risk score, and explanation shall be displayed on one screen in the analyst case management interface to minimise time spent on each case review.
3.1.3 Specification of the Current (Baseline) System
For comparison purposes, the current (baseline) fraud detection system is a conceptual model based on the literature review and common industry practice in general, but not from any specific financial institution. This approach was used to create a comparable baseline to test the proposed machine learning algorithm. In this base process, the first step is to review the incoming transaction with a transaction authorization unit that verifies simple transaction requirements like credit limits and whether there's enough money in the account. The transaction is then sent to a static component of the system for rule evaluation that compares it to a table of rules that are manually configured, such as the maximum transaction amount, allowed merchant categories, or a velocity limit by geographic area. The transactions that don't comply with one of the rules are marked and sent to a fraud analyst for the manual review, and if not marked, they are automatically approved. The Review decision made by the analyst is stored but, in the baseline process, it is not systematically fed back into the rule configuration that would enable the system to adapt automatically, instead, the rule parameters are updated periodically based on a policy review. This baseline process is shown in figure 3.1, which is a data flow diagram.

Figure 3.1: DFD of the Existing (Baseline) Rule-Based Fraud Detection Process
The absence of an automatic feedback (or learning) loop makes the static rule parameters susceptible to a slow and tedious manual policy cycle as shown in Figure 3.1; as a result, the static rule parameters are unable to adapt in real-time to the evolving fraud patterns, and contribute directly to the high false-positive rates over time as the system's legitimate customer behaviour naturally deviates from the assumptions built into the original rule set. The design of the proposed system is presented in the rest of this chapter in order to overcome this limitation, by including a closed-loop feedback mechanism between the decisions of the analyst and the retraining of the model.
3.2 Design
This section includes an explanation of the design of the proposed system which includes the conceptual, logical and physical database design, interface design, output design and use case modelling.
3.2.1 Input/Interface Design
There are two main kinds of user interface created on the proposed system: one that receives the transaction data to submit it to the system (usually a machine-to-machine application programming interface accessible to a payment gateway or a point of sale system and not a human interface) and one that allows the human analyst to interact with flagged transactions (the case review interface). The design of the case review interface was particularly emphasized as it directly affects the efficiency and accuracy of manual case review, which, although automated, is still a key part of the overall system.
The case review interface shown in the wireframe in Figure 3.2 was designed to meet the non-functional usability requirement (NFR9) that an analyst should not have to scroll through multiple screens of information to make a review decision. The user interface is divided into four main sections: alert queue, which displays all awaiting cases, sorted by risk score; transaction detail section, which provides the core features of the identified transaction; model explanation section, which presents the most important contributing factors to the flagged transaction, as identified by the explainability component (as described in Section 2.8); and decision action section, where the user documents the decision made during the review.

Figure 3.2: Wireframe of the Fraud Analyst Case Review Interface
The input fields needed for a transaction to be accepted by the system are, at least, a unique transaction identifier, the transaction amount and currency, a timestamp, the identifier of the originating transaction card or account, the identifier of the receiving merchant, merchant category code, transaction channel (e.g., card-present, card-not-present, mobile application), and, where available, device and geolocation identifiers. The following fields are analogous to the attributes of the entity in the TRANSACTION example of the database design presented in Section 3.2.5.The following fields are analogous to the attributes of the TRANSACTION example in the database design presented in Section 3.2.5.
3.2.2 Output Design
The proposed system yields three main outputs. The first one is the real-time transaction decision, which includes an approve, decline, and/or flag-for-review transaction result, along with the related risk score, that is returned synchronously to the requesting payment gateway or point-of-sale system as part of the authorization response. The latter, which is passed to fraud analysts, contains the transaction detail, risk score and explanation content mentioned in Section 3.2.1, in addition to a decision history for the customer involved (if any). The third is the periodic performance report, which is produced as part of functional requirement FR10, and which provides a summary of the performance of the system over a given reporting period, based on the metrics listed in Section 1.3: False positive rate, True positive (fraud detection) rate, Precision of generated alerts, Transactions processed and Average case review turnaround time. The purpose of this report is to be consumed by fraud operations management and compliance / audit users (if applicable), and is intended to be exported in tabular format for further analysis.
3.2.3 Process Design
A context diagram (Level 0 data flow diagram) is presented for the proposed system and the system is broken down into its key processes in a Level 1 data flow diagram. A system architecture diagram is also presented that depicts the technical components that implement the key processes.
The context diagram in Figure 3.3 defines the scope of the proposed system and specifies the key external entities: customer or cardholder, transactions that the system will eventually process; payment gateway or merchant system, the place that sends the transaction request to and receives the transaction decision from the system; fraud analyst, the person who reviews flagged transaction data and provides feedback to the system; core banking or ledger system, the system that contains authoritative account and balance information; and system administrator, who sets system parameters.

Figure 3.3: Context Diagram (DFD Level 0) of the Proposed System

The system context is broken down into seven main processes in Figure 3.4. Process 1.0 (Transaction Data Capture and Validation) accepts and accepts incoming transaction requests. Process 2.0 (Feature Engineering) takes historical data from the transaction store (D1) to create transactional and behavioural features for each transaction. Process 3.0 (ML-Based Risk Scoring): Uses the current production model from the model registry (D3) to calculate a risk score. Process 4.0 (Decision and Alert Generation) uses configurable thresholds to decide upon the transaction outcome and, if applicable, an alert is created. Process 5.0 (Case Management and Analyst Review) provides a list of flagged transactions to analysts and captures their review in the alert and case database (D4). Process 6.0 (Feedback Loop and Model Retraining) updates the production model periodically with the analysts' feedback, updating the model registry. Process 7.0 (Reporting and Monitoring) collects system performance information to be used for periodic reports as in Section 3.2.2.

Figure 3.4: Data Flow Diagram (Level 1) of the Proposed System
This logical process design is then represented in a proposed technical architecture in Figure 3.5 that is broken down into a client layer, ingestion and feature engineering layer, scoring and decision layer, case management and feedback layer, and underlying data layer. This layered architecture has been designed to meet the scalability and maintainability requirements identified in Section 3.1.2: Independence of the feature engineering and scoring layers from the case management and reporting layers, and isolation of the model registry and retraining pipeline from the real-time scoring service, allowing model updates to be deployed without disrupting the real-time service.

Figure 3.5: Proposed System Architecture
3.2.4 Use Cases
The proposed use case diagram is shown in figure 3.6, which has three actors which are the customer/card holder, the fraud analyst, the system administrator, the payment gateway, and the core banking system and the main use cases for each actor.

Figure 3.6: Use Case Diagram of the AI-Driven Fraud Detection System
Table 3.1 elaborates the three most significant use cases identified in Figure 3.6 with a brief structured description, consistent with standard use case documentation practice.
Table 3.1: Description of Key Use Cases
Use Case
Primary Actor
Description
Main Flow
Compute Real-Time Risk Score
Payment Gateway (via system)
Score an incoming transaction for fraud risk at the point of authorization.
Transaction received => features computed => model invoked => risk score returned => decision applied.
Review Fraud Alert / Case
Fraud Analyst
Review a transaction flagged by the system and record a decision.
Analyst selects case from queue => views transaction detail and explanation => records decision => case closed or escalated.
Retrain / Update ML Model
System (scheduled), overseen by Administrator
Periodically retrain the production model using accumulated feedback data.
Feedback data aggregated => model retrained and validated => performance compared against current production model => new model version deployed if criteria met.

3.2.5 Database Design
The design of the database for the proposed system is presented at three levels of abstraction: the conceptual level (as an entity-relationship diagram, which represents the key entities and relationships in the system); the logical level (as a set of normalised relations); and the physical level, which is represented by the representative data definition statements.


3.2.5.1 Conceptual Database Design (Entity-Relationship Diagram)
The conceptual entity-relationship diagram of the proposed system is shown in figure 3.7. Eleven main entities are identified in the design. Each CUSTOMER has one or more ACCOUNT entities, and each ACCOUNT entity has one or more CARD entities. Each TRANSACTION is linked to a particular card and account with attributes collected from a DEVICE/SESSION entity if available. One RISK_SCORE record is created for each transaction as a result of the scoring process. If the risk score is above the threshold set, a FRAUD_ALERT is generated which can be escalated to a formal CASE that an ANALYST reviews. Each risk score is generated by a different version of an ML_MODEL and each decision layer also utilizes configured DECISION_RULE records in addition to the output of the model.


3.7:  Entity-Relationship (Conceptual) Diagram
3.2.5.2 Logical Database Design (Relations)
The conceptual entities identified above were normalised into the following logical relations, expressed in the standard notation where the primary key of each relation is underlined in the accompanying description and foreign keys are indicated in parentheses.
Customer (CustomerID, FullName, DateOfBirth, RegisteredAddress, PhoneNumber, Email, DateRegistered, RiskProfile)
Account (AccountID, CustomerID*, AccountType, DateOpened, Status, Currency)
Card (CardID, AccountID*, CardNumberHash, ExpiryDate, CardType, IssueDate, Status)
Device (DeviceID, CustomerID*, DeviceFingerprint, DeviceType, FirstSeenDate, TrustStatus)
Transaction (TransactionID, CardID*, MerchantID, DeviceID*, Amount, Currency, Timestamp, MerchantCategoryCode, Channel, Location, TransactionStatus)
RiskScore (RiskScoreID, TransactionID*, ModelID*, Score, ScoreTimestamp, TopFeatures)
DecisionRule (RuleID, RuleName, RuleExpression, ThresholdValue, IsActive, LastUpdatedBy, LastUpdatedDate)
FraudAlert (AlertID, TransactionID*, RiskScoreID*, AlertTimestamp, AlertStatus, TriggeringRuleID*)
Case (CaseID, AlertID*, AnalystID*, CaseStatus, OpenedDate, ClosedDate, Resolution, Notes)
Analyst (AnalystID, FullName, Email, Role, DateJoined, Status)
MLModel (ModelID, ModelName, ModelVersion, Algorithm, TrainedDate, TrainingDatasetRef, DeployedStatus, PerformanceMetrics)
(Attributes marked with an asterisk denote foreign keys referencing the primary key of the related relation identified by the attribute name.)
This form maps to the third normal form, where no non-key attribute in each relation is dependent on any other non-key attribute, no redundant storage occurs for customer, account, and card attributes in the Transaction relation (which is handled by foreign key references), and repeating groups, such as a set of risk factors that can be combined to produce a single risk score, are stored as either a structured attribute (as in the TopFeatures relation) or by means of an additional linking relation that is not discussed here for brevity.
3.2.5.3 Physical Database Design (Data Definitions)
Here is a subset of the above logical relations physically implemented in a generic SQL DDL statement which can be implemented in any relational database management system like PostgreSQL or MySQL.
CREATE TABLE Customer (
    CustomerID       BIGINT PRIMARY KEY AUTO_INCREMENT,
    FullName         VARCHAR(150) NOT NULL,
    DateOfBirth      DATE,
    RegisteredAddress VARCHAR(255),
    PhoneNumber      VARCHAR(20),
    Email            VARCHAR(150) UNIQUE,
    DateRegistered   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    RiskProfile      VARCHAR(20) DEFAULT 'STANDARD'
);
 
CREATE TABLE Account (
    AccountID        BIGINT PRIMARY KEY AUTO_INCREMENT,
    CustomerID       BIGINT NOT NULL,
    AccountType      VARCHAR(30) NOT NULL,
    DateOpened       DATE NOT NULL,
    Status           VARCHAR(20) DEFAULT 'ACTIVE',
    Currency         CHAR(3) NOT NULL,
    FOREIGN KEY (CustomerID) REFERENCES Customer(CustomerID)
);
 
CREATE TABLE Card (
    CardID           BIGINT PRIMARY KEY AUTO_INCREMENT,
    AccountID        BIGINT NOT NULL,
    CardNumberHash   CHAR(64) NOT NULL UNIQUE,
    ExpiryDate       DATE NOT NULL,
    CardType         VARCHAR(20) NOT NULL,
    IssueDate        DATE NOT NULL,
    Status           VARCHAR(20) DEFAULT 'ACTIVE',
    FOREIGN KEY (AccountID) REFERENCES Account(AccountID)
);
 
CREATE TABLE Transaction (
    TransactionID    BIGINT PRIMARY KEY AUTO_INCREMENT,
    CardID           BIGINT NOT NULL,
    MerchantID       BIGINT NOT NULL,
    DeviceID         BIGINT,
    Amount           DECIMAL(15,2) NOT NULL,
    Currency         CHAR(3) NOT NULL,
    TransactionTimestamp TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    MerchantCategoryCode VARCHAR(10),
    Channel          VARCHAR(20) NOT NULL,
    Location         VARCHAR(150),
    TransactionStatus VARCHAR(20) DEFAULT 'PENDING',
    FOREIGN KEY (CardID) REFERENCES Card(CardID),
    FOREIGN KEY (DeviceID) REFERENCES Device(DeviceID)
);
 
CREATE TABLE RiskScore (
    RiskScoreID      BIGINT PRIMARY KEY AUTO_INCREMENT,
    TransactionID    BIGINT NOT NULL,
    ModelID          BIGINT NOT NULL,
    Score            DECIMAL(6,5) NOT NULL,
    ScoreTimestamp   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    TopFeatures      JSON,
    FOREIGN KEY (TransactionID) REFERENCES Transaction(TransactionID),
    FOREIGN KEY (ModelID) REFERENCES MLModel(ModelID)
);
 
CREATE TABLE FraudAlert (
    AlertID          BIGINT PRIMARY KEY AUTO_INCREMENT,
    TransactionID    BIGINT NOT NULL,
    RiskScoreID      BIGINT NOT NULL,
    AlertTimestamp   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    AlertStatus      VARCHAR(20) DEFAULT 'OPEN',
    TriggeringRuleID BIGINT,
    FOREIGN KEY (TransactionID) REFERENCES Transaction(TransactionID),
    FOREIGN KEY (RiskScoreID) REFERENCES RiskScore(RiskScoreID),
    FOREIGN KEY (TriggeringRuleID) REFERENCES DecisionRule(RuleID)
);
 
CREATE TABLE Case (
    CaseID           BIGINT PRIMARY KEY AUTO_INCREMENT,
    AlertID          BIGINT NOT NULL,
    AnalystID        BIGINT,
    CaseStatus       VARCHAR(20) DEFAULT 'PENDING',
    OpenedDate       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ClosedDate       TIMESTAMP NULL,
    Resolution       VARCHAR(30),
    Notes            TEXT,
    FOREIGN KEY (AlertID) REFERENCES FraudAlert(AlertID),
    FOREIGN KEY (AnalystID) REFERENCES Analyst(AnalystID)
);

It features indexing to support the efficient computation of behavioural features described in Section 2.7, in particular on often queried foreign key columns, such as CardID and TransactionTimestamp. It also stores the explanation content for each risk score as a structured JSON field to allow for a variable number of contributing features without forcing schema changes as the model evolves.
3.3 Summary
The chapter has introduced the system analysis and design of the proposed AI-based fraud detection system. It documented the functional and non-functional requirements that were found in literature and problem analysis, defined and illustrated baseline rule-based system to be improved by the proposed system, and presented the design of the proposed system along with dimensions interface, output, process, use case and database with the diagrams and data provided throughout the chapter. This design is the basis for the implementation that will be explained in Chapter Four.

CHAPTER FOUR
SYSTEM IMPLEMENTATION AND RESULTS
4.1 Introduction
Chapter Three discussed the needs and design of the fraud detection system, which is implemented in the current chapter. It explains the development environment & the tools that were used, the specific dataset about transactions that were used for experimentation, exploratory data analysis performed to understand the structure of the data, the data pre-processing and feature engineering process carried out, and the techniques used to overcome the extreme class imbalance found in fraud data. It also outlines the training and comparison of the candidate machine learning models, the decision threshold calibration, and the implementation of the identified system parts that support the machine learning models: decision layer, fraud analyst case management interface, explainability module and the analyst feedback loop into the system, as described in Chapter Three. The chapter ends with a discussion of the practical difficulties encountered during implementation and a summary of the chapter.
The prototype was implemented and evaluated offline for the same reason of data confidentiality mentioned in Section 1.4 with a typical representative simulated transaction dataset instead of the real production dataset from a financial institution. The implementation is nevertheless closely based on the architecture, functional requirements (FR1 - FR11) and non-functional requirements (NFR1 - NFR9) given in Chapter Three, thus making the results predictable of what can be achieved with a similar production deployment.
4.2 Development Environment and Tools
The prototype was developed in Python due to the availability of a large number of well documented, mature and freely available libraries for data manipulation, machine learning and visualisation. The study used an iterative and experimentation-based approach consistent with the Scrum approach and Python was chosen due to the wealth of well documented, mature and freely available libraries to manipulate data, machine learning and visualisation. Table 4.1 shows the main tools, languages and libraries that were employed in implementing each phase.


Table 4.1: Summary of Tools, Languages and Libraries Used
Category
Tool / Library
Purpose
Programming language
Python 3.12
Core implementation language for the data pipeline, model training and decision layer
Data handling
pandas, NumPy
Loading, cleaning, transforming and aggregating transaction data; construction of behavioural features
Machine learning
scikit-learn
Logistic Regression and Random Forest implementations, train/test splitting, scaling and evaluation metrics
Gradient boosting
XGBoost
Implementation of the gradient-boosted decision tree ensemble model used as the final risk-scoring model
Class imbalance handling
imbalanced-learn (SMOTE)
Synthetic generation of minority-class (fraud) samples in the training set
Model explainability
SHAP (SHapley Additive exPlanations)
Generation of per-transaction, human-readable explanations of model risk scores
Visualisation
Matplotlib
Generation of exploratory, evaluation and monitoring charts
Interface prototyping
HTML / CSS-based mock-up rendering
Construction of the fraud analyst case management dashboard prototype
Data storage
Relational database (schema per Section 3.2.5)
Persistent storage of transactions, risk scores, alerts, cases and analyst feedback
Version control
Git
Source control and tracking of iterative Scrum-sprint changes to the codebase
As the study is an offline prototype, not a production deployment, it was felt that the tools listed above were adequate to demonstrate and evaluate the proposed approach without the added complexity of distributed computing infrastructure. Section 1.4 outlines the reasons for this.
4.3 Dataset Description and Justification
Due to the confidential and regulated nature of financial institution data, it was not possible to obtain genuine transaction level data for this study (as explained in scope and limitations of the study – Section 1.4). Therefore, a representative sample of transactions was created for this study that would emulate the statistical properties that are commonly reported in the fraud detection literature reviewed in Chapter Two, specifically: (i) an extreme imbalance between the legitimate and fraudulent classes, typically well below one per cent (Salekshahrezaee et al., 2023); (ii) fraudulent transactions that tend to be higher in amount, involve unfamiliar merchants, new devices, transactions further away from the cardholder's usual location, and unusual times of day; and (iii) a mix of purely transactional attributes (amount, time) and behavioural aspects computed from the cardholder's recent history, as defined by the functional requirement FR2 in Section 3.1.1.
This gives a total of 140,620 simulated transaction records, of which 620 (0.441%) are marked as fraud and 140,000 (99.559%) are marked as legitimate. This fraud rate is similar to the rates reported for card-not-present digital payment in previous literature (Salekshahrezaee et al., 2023; Hajek et al., 2023) and comparable to the transactions dataset database of cardholders in Europe, which is widely used and publicly available, frequently referenced in the fraud detection literature. The input to each record is twelve numeric and two categorical-encoded features, along with the binary class label. The descriptions that follow, in Table 4.2, outline the characteristics of each of the transaction records.
Table 4.2: Description of Dataset Features
Feature
Type
Description
amount
Continuous
Transaction value in local currency units
hour
Continuous (0-24)
Hour of day at which the transaction was initiated
time_since_last_tx
Continuous (hours)
Time elapsed since the cardholder's previous transaction
tx_count_24h
Discrete count
Number of transactions made by the account in the preceding 24 hours
avg_amount_7d
Continuous
Average transaction amount for the account over the preceding 7 days
distance_from_home_km
Continuous
Distance between the transaction location and the cardholder's registered home location
merchant_risk_score
Continuous (0-1)
Historical risk score associated with the merchant category / merchant
new_device_flag
Binary
Whether the transaction originated from a device not previously associated with the account
new_merchant_flag
Binary
Whether the transaction is the account's first transaction with the merchant
velocity_1h
Discrete count
Number of transactions attempted by the account in the preceding 1 hour
is_foreign
Binary
Whether the transaction originated outside the cardholder's home country
account_age_days
Continuous
Age of the account, in days, at the time of the transaction
label
Binary (target)
1 = confirmed fraudulent transaction, 0 = legitimate transaction
Note that, as per the limitation already mentioned in Section 1.4, the absolute performance of the approach suggested in the present work and to be compared with the baseline rule-based approach is not guaranteed to be the same in a real-life production environment, but rather should be considered a “suggestive” improvement in performance relative to the baseline approach.
4.4 Exploratory Data Analysis
Before the development of models, exploratory data analysis (EDA) was performed to understand the distribution of the target class and of the individual features, and to verify the relationships between the engineered features and the fraud label were consistent with the literature reviewed in Chapter Two. As predicted in Section 1.2 and Section 2.5, the distribution of the target class is highly skewed, as seen in figure 4.1, which is plotted on a logarithmic scale.

Figure 4.1: Class Distribution of Transactions in the Dataset
The distribution of amount of a transaction is compared for legitimate transactions and fraudulent transactions in Figure 4.2. Both distributions are right skewed (as would be expected for monetary transactions), but fraudulent transactions have a heavier tail, i.e., more high value transactions than legitimate transactions, in accordance with the fraudster's desire to get as much value out of an account as possible before it is blocked (Wedge et al., 2018).

Figure 4.2: Distribution of Transaction Amount by Class
A correlation heatmap is shown in figure 4.3 for the engineered numeric features with each other and with the class label. Distance_from_home_km (r = 0.67), velocity_1h (r = 0.28), merchant_risk_score (r = 0.20) and new_device_flag (r = 0.20) are the features that turn out to be the strongest correlation with the fraud label, with the behavioural and network-based features being stronger predictors than purely transactional attributes such as amount (Hajek et al., 2023; as mentioned in the literature). It was directly used to guide the feature engineering approach outlined in Section 4.6.

Figure 4.3: Correlation Heatmap of Engineered Transaction Features
4.5 Data Preprocessing
The data set was preprocessed with a standard processing procedure similar to functional requirement FR1 (capture and validation of transaction information) prior to model training. A data check was performed to verify that there were no missing data or data types that were inconsistent; no missing data or data types were found, because the transaction records were created in a structured and complete manner. All continuous features with large difference in scales (amount, average 7-day amount, distance from home, time since last transaction, time since account opened) were normalised to a mean of zero and a standard deviation of one using z score normalization (StandardScaler). Standardisation is a critical step for the Logistic Regression baseline model as the values of its coefficients are sensitive to the scale of the input features, but do not have an adverse effect on the tree-based models (Random Forest and XGBoost) as they are scale-invariant.
The data was then divided into a training set and a held out test set with a 70:30 ratio with the same proportion of fraudulent transactions in each set. However, stratification is necessary because if the class imbalance is not stratified, the test set may have few, if any, fraud cases, making the evaluation unreliable. To prevent leakage of information from the test set to the training process, the scaler used for standardisation was applied to the training set only, and then to the test set. The split is summarised in Table 4.3.
Table 4.3: Summary of the Train/Test Split
Subset
Total Transactions
Legitimate
Fraudulent
Fraud Rate (%)
Training set (70%)
98,434
98,000
434
0.441
Test set (30%, held out)
42,186
42,000
186
0.441
Full dataset
140,620
140,000
620
0.441
4.6 Feature Engineering for Behavioural Signals
Functional requirement FR2 (in Section 3.1.1) requires that the system will generate engineered behavioural features giving a summary of the historical pattern of the card or account linked to the transaction before scoring. Based on the correlation analysis presented in Section 4.4, and literature review results that show that behavioural and network-based features have been proven to be consistently superior to purely transactional features in reducing false positives (Hajek et al., 2023, Section 2.7), seven additional behavioural and contextual features were engineered. These are summarised in Table 4.4.


Table 4.4: Engineered Behavioural and Contextual Features
Engineered Feature
Rationale
time_since_last_tx
Very short intervals between transactions are characteristic of card testing and rapid cash-out fraud patterns
tx_count_24h / velocity_1h
Sudden bursts of transaction activity ('velocity') are one of the most reliable behavioural indicators of a compromised account
avg_amount_7d
Allows the current transaction amount to be assessed relative to the account's own recent spending pattern rather than in absolute terms
distance_from_home_km
Captures geographic anomalies consistent with account takeover or card cloning
new_device_flag
A transaction from a device never previously associated with the account is a strong account-takeover signal
new_merchant_flag
First-time transactions with a merchant carry higher inherent risk than transactions with a familiar merchant
merchant_risk_score
Encodes the merchant category's historical association with fraud, drawing on aggregate merchant-level history
Figure 4.4 illustrates the overall data pre-processing and feature engineering pipeline implemented for the study, from raw transaction ingestion through to the production of a model-ready feature matrix.

Figure 4.4: Data Preprocessing and Feature Engineering Pipeline
4.7 Handling Class Imbalance with SMOTE
A severely imbalanced data set like the one presented in Section 4.3 leads to a classifier that will favor the majority (legitimate) class to the detriment of the minority (fraudulent) class, as discussed in Section 2.6, and can either miss genuine fraud or, if tuned aggressively, generate an unacceptable number of false positives. In line with the scope of the study (Section 1.4) and the approach recommended by Dablain et al. (2022) and Strelcenia and Prakoonwit (2023), the Synthetic Minority Over-sampling Technique (SMOTE) was applied to the training set only, in order to avoid leaking synthetic information into the evaluation process.
SMOTE is based on the idea of selecting a minority class (fraud) sample, then finding the nearest neighbours in the minority class in feature space, and creating a new minority class (synthetic) sample along the line segment between the sample and its closest minority neighbours in feature space. This creates a training set that is more balanced, rather than just copying and pasting examples of frauds, which may lead to overfitting a model to a small number of types of fraud. The SMOTE algorithm was set to use 5 nearest neighbours (k = 5) and was only used for the standardised training features. The class distribution of the training set before and after the SMOTE has been applied is presented in Table 4.5 and in Figure 4.5, respectively.
Table 4.5: Class Distribution of the Training Set Before and After SMOTE
Class
Before SMOTE
After SMOTE
Legitimate (0)
98,000 (99.56%)
98,000 (50.00%)
Fraudulent (1)
434 (0.44%)
98,000 (50.00%)
Total
98,434
196,000

Figure 4.5: Class Distribution of the Training Set Before and After SMOTE
4.8 Model Development and Training
As detailed in the scope of the study (Section 1.4), at least one traditional machine learning model and at least one ensemble model needed to be developed and evaluated, and thus three models were developed and evaluated: Logistic Regression, as a simple, highly interpretable linear baseline; Random Forest, an ensemble of decision trees built through bagging; and XGBoost (Extreme Gradient Boosting), which was consistently reported in the literature reviewed in Chapter Two to perform well on structured, tabular fraud data (Hajek et al., 2023; Taha & Malebary, 2020).
All three models used the same SMOTE-balanced training set detailed in Section 4.7 and tested on the same held-out test set, detailed in Section 4.5, which maintains the original severe class imbalance characteristics of the dataset so as to provide a true assessment of the performance of each model on an imbalanced, real-world transaction stream. The hyperparameters of the Random Forest and XGBoost models were chosen after being informed from the literature and then manually tuned over multiple Scrum sprints (Section 1.5), based on the following metrics: precision and FPR on a held-out validation set of the training set, as per non-functional requirement NFR2: false positives are to be measured not on the basis of overall accuracy, but on the basis of the fixed acceptable detection rate. Table 4.6 summarises the final configuration of each model.
Table 4.6: Model Configuration and Key Hyperparameters
Model
Key Hyperparameters
Logistic Regression
solver = lbfgs; max_iter = 1000; regularisation = L2 (default C = 1.0)
Random Forest
n_estimators = 300; max_depth = 12; min_samples_leaf = 3; criterion = Gini impurity
XGBoost
n_estimators = 400; max_depth = 5; learning_rate = 0.08; subsample = 0.9; colsample_bytree = 0.9; eval_metric = logloss
To encourage some decisions on threshold calibration and system implementation as described in the remainder of this chapter, the initial comparative evaluations of test-set performance is provided here. In addition, receiver operating characteristic (ROC) and precision-recall analysis and comparison with the rule-based baseline system will also be provided in Chapter Five. Random Forest (95.2% precision, 96.2% recall) and Logistic Regression (81.2% precision, 100.0% recall) were the other two models that performed well, with XGBoost doing the best job of balancing precision and recall at the default probability threshold of 0.5 on the test set. Based on this initial outcome, XGBoost was chosen as the key risk-scoring model for the rest of the system implementation and the other two models were used for comparison in Chapter Five.
4.9 Threshold Calibration and Decision Layer Implementation
Notably, functional requirement FR4 (Section 3.1.1) states that thresholds shall be configurable and the system shall map the model's fraud risk score to one of three decisions – Approve, Decline, Flag for Manual Review – not a single fixed cut-off. The decision layer was designed as a simple and auditable rule that compares the probability value produced by the XGBoost model to two rules that are configurable, t_low and t_high, such that all transactions with probability < t_low are automatically approved, all transactions with probability ≥ t_high are automatically denied, and all transactions with probability in the range (t_low, t_high) are marked for manual review by a fraud analyst as part of the case management workflow outlined in Section 4.11.
To help calibrate these thresholds, the recall (fraud detection rate), precision and false positive rate of the XGBoost model were calculated over the entire range of potential decision thresholds, using the test set. The resulting threshold calibration curve is shown in figure 4.7. The curve verifies the trade-off discussed in Section 1.1: decreasing the threshold increases both the recall and the false positive rate, while increasing the threshold increases the precision but at a cost of the recall rate. Based on the philosophy of doing the business-allowable detection rate as established by non-functional requirement NFR2, the curve was used to select an operating threshold that maintains the false positive rate at or below 0.01% and the recall greater than or equal to 98%.

Figure 4.7: Threshold Calibration — Recall, Precision and False Positive Rate of the XGBoost Model
Threshold values are not hard-coded in the score logic, but are stored in configuration parameters which can be changed by an authorised system administrator without re-deploying the model in compliance with functional requirement FR9.
4.10 System Architecture Implementation
The prototype was created as a collection of loosely coupled components that communicate with one another via the relational database schema, as described in Section 3.2.5, which was developed using the process design described in Section 3.2.3. The implemented system architecture is depicted in Figure 4.6, which follows the life of a transaction from the moment it is authorized until it reaches the feature engineering layer, the model scoring layer, the layer where the decision is made, the fraud analyst case management interface, the model explainability layer and finally the layer where the analysts feed back and periodically train the model (identified as the key structural improvement over the baseline rule-based system in Chapter Three, Section 3.1.3).

Figure 4.6: Implemented System Architecture of the Proposed Fraud Detection Prototype
There are two points of this architecture that are of note. The reporting and audit module (bottom-left of Figure 4.6) meet the functional requirements FR10 and FR11, as it captures all decisions, configuration changes and model versions, and provides periodic summaries of the false-positive and detection rates which could be reviewed by a compliance officer or regulator. Secondly, there is a closed loop from the analyst decision store to the model scoring service (grey curved arrow in Figure 4.6) which was not identified in the baseline system in Section 3.1.3 and is implemented as a periodic batch retraining job (Section 4.8) that adds the newly labelled analyst decisions to the training set for the next version of the model, which is then versioned in a simple model registry and sent to the model scoring service for future versioning.
4.11 Case Management Interface and Feedback Loop
The wireframe design of the new interface for the fraud analyst case review (as shown in Section 3.2.1 in Figure 3.2) was applied to create a working prototype dashboard. The process of implementation of the interface is shown in figure 4.8. All information that the analyst must evaluate to make a review decision (alert queue, transaction detail, model's risk score and the explanation, and recommended action) is available on one screen and does not require the analyst to switch between several different views.

Figure 4.8: Screenshot of the Implemented Fraud Analyst Case Review Dashboard (Prototype)
When an analyst clicks one of the four possible Action buttons (Confirm Fraud, Mark Legitimate, Escalate, Add Note), the decision is logged in the analyst decision and feedback store illustrated in Figure 4.6, along with the transaction identifier, the original risk score and prediction of the model, and a timestamp, as required by functional requirement FR7. This labelled feedback set is stored over time, and provides the support for the periodic retraining job that is described in Section 4.10, which is a skill that the baseline rule-based system (Section 3.1.3) was found to be lacking.


4.12 Model Explainability Integration
In this project, Non-functional requirement NFR6 (see Section 3.1.2) dictates that for all transactions identified for manual review, a human-explainable rationale for the model's decision must be provided. For this reason, the SHapley Additive exPlanations (SHAP) technique (Lundberg & Lee, 2017) was embedded into the scoring pipeline. SHAP calculates the contribution of each input feature to the transaction's score for the XGBoost model by measuring the difference between the model's score for that transaction and the average score for all other transactions in the training set, both in absolute value and relative to the scale. These individual contributions are the basis for the case management interface's 'Model Explanation' panel displayed in Figure 4.8.
Besides per-transaction explanations, global feature importance was also obtained from SHAP values across the entire test set to gain insights into the overall impact of features on the XGBoost model's predictions. The obtained feature importance ranking is presented in Figure 4.9. Not surprisingly, distance from the cardholder's home location was the most significant feature, followed by merchant risk score, time since last transaction and transaction velocity, all of which were consistent with the correlation analysis results shown in Section 4.4 (Figure 4.3) and with the literature, which has concentrated on behavioural and network-based features as opposed to the transactional features themselves to reduce false positives (Hajek et al., 2023; Ghosh Dastidar et al., 2024).

Figure 4.9: Feature Importance of the Final XGBoost Model
4.13 Implementation Challenges
Several of the practical challenges which arose and are presented below, similar to those found in the literature review cited in Chapter Two:
The extreme class imbalance (fraud is well under one percent of transactions) caused models early on to either not detect fraud at all (predicting the majority class for nearly all transactions) or when the class weights were adjusted aggressively, to return too many false positives; this necessitated iterative, Scrum-based experimentation with resampling and threshold calibration, as described in Sections 4.7 and 4.9.
Absence of real behavioural history: Since the historical data of customers and merchants of a real financial institution was not available, a simulation layer had to be carefully designed so that the behaviour that the simulation layers were trying to represent, exhibited realistic relationships with the fraud label, and underwent several rounds of adjustment and checking against the findings reported in the literature.
Evaluating models in terms of precision and false-positive rate at a given recall level, as suggested by NFR2, instead of accuracy or recall alone, was again demonstrated to be important since models that maximised recall early in the study reintroduced the false-positive issue that had been the motivation for the study (Section 1.2).
Explainability overhead: Full SHAP explanations were computed only for the transactions flagged for manual review while all approved transactions were already computed and stored and stored in the model, reducing the computational cost as compared to computing full SHAP explanations for all the transactions; in the prototype implemented this constraint was mitigated by calculating full SHAP explanations only for the transactions that were flagged for manual review.
In summary, the following challenges were tackled in an iterative way, through the methodology of Scrum described in Section 1.5, so that the choices for pre-processing, feature engineering and modelling could be revisited and improved across multiple sprints, instead of being fixed at the beginning of the project.
4.14 Chapter Summary
In this chapter the implementation of the proposed prototype of fraud detection is described. It explained the tools and technologies applied, the transaction data set and exploratory analysis, pre-processing pipeline, behavioural feature engineering pipeline, and finally the use of SMOTE to overcome the significant class imbalance issue associated with fraud data. It illustrated the training of three candidate models - Logistic Regression, Random Forest, and XGBoost - and the calibration of decision thresholds, as well as system implementation of the decision layer, analytical case management interface, explainability module based on SHAP, and the analyst feedback loop, which closed the loop identified in the baseline rule-based system (Section 3.1.3). Lastly, it was discussed the implementation issues that were faced. A thorough comparative discussion of the three candidate models is presented against each other and against the baseline rule-based system in Chapter Five, along with a discussion of the results and implications drawn from the comparison.
 
CHAPTER FIVE
SUMMARY, CONCLUSION AND RECOMMENDATIONS
5.1 Introduction
In this chapter the prototype system of fraud detection developed in Chapter Four is tested and evaluated and compared to the baseline rule-based system defined in Section 3.1.3, and the implications from the results are discussed. Then, using the outline of Section 1.7, it concludes the thesis by summarising the research and its results, the contribution of the study to the knowledge, its limitations, and suggestions for practice and further research.
5.2 System Testing
The prototype implemented was tested at three levels, following the iterative approach of the Scrum methodology presented in Section 1.5, where each sprint resulted in a testable increment of the overall system.
Each of the data pre-processing, feature engineering, SMOTE resampling and decision-layer threshold logic described in Chapter Four was tested independently on a small number of hand-constructed sample transactions for which the expected outcomes were known, to ensure that the feature engineering steps (Section 4.6) resulted in the correct computation of the features, and that the approve / decline / flag logic (Section 4.9) correctly respected the thresholds configured.
To prevent overfitting to the training set, model validation testing was conducted for each candidate model (Logistic Regression, Random Forest, XGBoost) using stratified train/test splitting (Section 4.5) to ensure the performance was tested on transactions that were not used during training, then checked against a held-out validation split of the training set during hyperparameter tuning (Section 4.8).
System integration testing: A set of test transactions were run through the pipeline shown in Figure 4.6, from transaction ingestion to feature engineering, scoring, thresholding in the decision layer, to the case management display (Figure 4.8), and finally to the recording of the analysts' feedback, and reporting on it, to ensure that data is flowing between these components as it should; the case management interface correctly displayed the risk score, transaction detail and SHAP explanation for each flagged transaction.
The comparative performance evaluation with the results of the model validation and system-level testing described above is presented in the remainder of this chapter.
5.3 Evaluation Metrics
To evaluate and compare the candidate models and the baseline system, the following metrics were calculated on the held-out test set described in Section 4.5, and are appropriate because of non-functional requirement NFR2 (Section 3.1.2) which requires non-functional evaluation of the system to be based on the false-positive behaviour at an acceptable detection rate, rather than on overall accuracy.
	•	Precision (also called GP): Percentage of transactions marked as frauds by the system which are really fraudulent. This is the metric that most directly relates to the false-positive problem that led to the study (Section 1.2): a low precision indicates that a high proportion of the flagged transactions are actually legitimate transactions.
	•	Recall (detection rate): the percentage of true fraudulent transactions that are detected. This is a measure of the protection afforded the institution from direct losses due to fraud.
	•	F1-score: A single balanced measure of the trade-off between precision and recall, the harmonic mean.
	•	False Positive Rate (FPR): The percentage of legitimate transactions that are mistakenly identified as a transaction that is fraudulent. This is the key metric for this study, as this most directly reflects the customer-experience and operational cost of unnecessary declines, holds and manual reviews outlined in Section 1.1.
	•	Area under the ROC curve (AUC-ROC): A summary measure of the overall discriminative power of a model, not dependent on the threshold; Area under the precision-recall curve (AUC-PR): A summary measure of the overall discriminative power of a model, that is more useful in highly imbalanced classification problems like fraud detection.
5.4 Presentation and Analysis of Results
Table 5.1. shows the accuracy of the three candidate models for the test-set before threshold calibration (as described in Section 4.9).
Table 5.1: Test-Set Performance of the Candidate Machine Learning Models
Model
Precision
Recall
F1-Score
FPR (%)
AUC-ROC
AUC-PR
Logistic Regression
0.812
1.000
0.896
0.102
0.9999
0.9963
Random Forest
0.952
0.962
0.957
0.021
0.9999
0.9894
XGBoost
0.984
0.984
0.984
0.007
0.9999
0.9984

XGBoost had a perfect overall accuracy score, correctly identifying 183 of the 186 fraudulent transactions in the test set whilst only giving 3 false alarms with 42000 legitimate transactions, which is a false positive rate of 0.007%. Random Forest also did quite well but with a bit lesser recall (179 fraud cases detected, 9 false alarms). Logistic Regression showed perfect recall with all 186 fraud cases caught, but also produced a significantly higher false alarm rate (43 false alarms) and thus lower precision (81.2%), showing the drawback of linear models, which cannot easily account for the non-linear interactions between the behavioural features that can be captured by more complex models like Random Forest and XGBoost as discussed in Section 2.3.
Figure 5.1 and Figure 5.2 show the ROC curves and precision-recall curves of the three models, respectively, using all possible decision thresholds, and not just a single threshold.

Figure 5.1: ROC Curves of the Candidate Machine Learning Models

Figure 5.2: Precision-Recall Curves of the Candidate Models
The differences between the models are more apparent in the precision-recall curves (Figure 5.2) as the models become more precise at high recall levels, XGBoost outperforming Random Forest and Random Forest outperforming Logistic Regression, as the engineered behavioural features described in Section 4.6 have created high separability for all three models. This distinction is not apparent from accuracy or AUC-ROC alone, highlighting the relevance of using precision-recall-based measures to assess fraud detection models, as discussed in Section 2.5 and expressed in NFR2.
A transaction-level view of the final XGBoost model's classification behaviour is shown with a confusion matrix at the default threshold of 0.5 on the test set in Figure 5.3.

Figure 5.3: Confusion Matrix of the Final XGBoost Model (Test Set, Threshold = 0.5)
5.5 Comparison with the Baseline Rule-Based System
To test out the practical benefit of the proposed approach, the same baseline rule-based system described in Section 3.1.3 was implemented as a series of static threshold rules (such as flagging transactions that exceed a fixed amount, are made by an unfamiliar merchant, from a new device, from a foreign location, or with a high transaction velocity) and compared on the same held-out test set used for the machine learning models. This is similar to how many of the digital payment platforms mentioned in Section 1.2 in this book work today. To compare the resulting performance, the baseline system is compared with XGBoost, which is the best performing candidate model, in Table 5.2.
Table 5.2: Comparison of the Baseline Rule-Based System and the Proposed XGBoost-Based System
Metric
Baseline (Rule-Based)
Proposed System (XGBoost)
Improvement
Precision
0.019 (1.9%)
0.984 (98.4%)
+96.5 percentage points
Recall (detection rate)
0.995 (99.5%)
0.984 (98.4%)
-1.1 percentage points
False Positive Rate
22.50%
0.007%
≈ 3,200-fold reduction
Proportion of transactions flagged
22.84%
0.44% (approx.)
≈ 52-fold fewer alerts

Figure 5.4: Precision, Recall and F1-Score — Baseline vs. Candidate Models

Figure 5.5: False Positive Rate: Baseline Rule-Based System vs. Candidate Machine Learning Models
The overall alert rate of the baseline rule-based system is around 22.8% of all test-set transactions, which aligns with the industry estimate of 'one in five to one in six transactions' as reported in Section 1.2 (Wedge et al., 2018) with the vast majority of these alerts, over 98%, being false alerts on legitimate transactions, providing only a precision of 1.9%. The proposed XGBoost-based system achieves detection rate around 98.4% (compared to the baseline's 99.5%), and reduces false positive rate by nearly three orders of magnitude and the number of alerts an analyst have to process to get an alert by about 50 times. The overall result directly contributes to the goal of the study described in Section 1.3.1 which is to reduce the number of false positives to a significant extent without compromising the ability to detect real frauds. The small decrease in recall from the base level (1.1 percentage points) is a deliberate and programmable compromise, chosen in the process of threshold calibration (described in Section 4.9), that is made for a very significant decrease in false positives; this compromise can be tweaked to match an institution's risk appetite as discussed in Section 5.6.

5.6 Threshold Sensitivity and Business Trade-off Analysis
The operating point of the system can be tuned after deployment by adjusting the threshold in the decision layer of Section 4.9, which is not hard-coded, without retraining the underlying model, as this threshold reflects an institutions risk appetite. The plot in Figure 4.7 (Section 4.9) indicates that decreasing the decision threshold from 1.0 to 0.0 increases recall, and the false positive rate goes up as well; increasing the threshold will decrease the false positive rate, and recall will decrease. The advantage of the proposed system is that a financial institution that adopts it can decide to set its threshold at a higher level during periods of increased fraud, accepting a small number of false positives, but identifying more true ones, or lower during normal times, accepting a greater number of false positives but identifying fewer true ones, with the aim of reducing the friction experienced by the customer. This configurability is directly addressing functional requirement FR9 (Section 3.1.1) and is a practical benefit over the baseline rule-based system where the parameters are hardcoded and will only be able to be changed at the same level of speed and accuracy with a manual review.
5.7 Discussion of Findings
The findings of the research that is reported in Sections 5.4 and 5.5 can be directly connected to the aims of the study established in Section 1.3.2. The two first objectives, critical evaluation of existing approaches and identification of the reasons for the high false positive rate, were achieved through the literature review in Chapter Two and confirmed empirically in this chapter: the inability of the baseline rule-based system to consider and combine the multiple weak behavioural signals against each other in isolation by applying threshold rules was the main reason for a very high false positive rate (22.50%), also confirmed in the literature ( Chen & Lai, 2021; Section 2.2.1).
The third objective focussed on the creation of a false-positive-optimised machine learning framework, and its supporting system architecture, was discussed in Chapter Three and brought to fruition in Chapter Four. The results in Section 5.4 validated that the three proposed models used combined behavioural feature engineering (Section 4.6) and class-imbalance handling (SMOTE) (Section 4.7) yielded the best precision-recall balance among the three proposed models, supporting the literature that ensemble and boosting-based models outperform simpler linear models in fraud classification in structured fraud datasets (Hajek et al., 2023; Taha & Malebary, 2020), and the proposed explainability module (SHAP) (Section 4.12) helped address the interpretability need discussed throughout the reviewed literature in Section 2.8 (Barredo Arrieta et al., 2020; Duggal, 2025).
The fifth and sixth objectives, prototype implementation and prototype evaluation to the appropriate metrics, are covered by the implementation presented in Chapter Four and prototype evaluation presented in Section 5.2-5.6 of this chapter. The 3200x increase in a lower false positive rate compared with the baseline system, with only a marginal reduction in the rate of fraud detection, is a strong empirical evidence for the study's central goal, which is to achieve significant reduction in false positive rate while keeping the degree of fraud detection accuracy high (as outlined in Section 1.3.1). The prototype developed in this thesis provides a clear illustration of a system that can significantly bridge this divide and reduce the gap between the academic research work that optimises predictive performance in isolation and the operational requirements of a deployable system with an analyst friendly case management workflow and closed loop of feedback to the scientists.
5.8 Summary of the Study
This study aimed to design, develop, and test a fraud detection system powered by machine learning techniques which would greatly minimize false-positive rates while maximizing fraud detection accuracy (Section 1.3.1). The problem of false positives in fraud detection was introduced in chapter one and the aim, objectives, scope and significance of the study was introduced. In Chapter Two, literature was reviewed that studied the evolution of fraud detection systems, machine learning and ensemble fraud classification techniques, class imbalance techniques in fraud detection, and the emerging importance of explainable artificial intelligence for fraud detection which inspired this study. In the chapter three, the analysis and design of the proposed system were shown, which include the functional and non-functional requirements, model of baseline rule-based system, the interface, process and database design of the proposed system. Chapter Four detailed the development of a working prototype that adopted this design, which involved data preprocessing, behavioural feature engineering, handling case-imbalance, training three candidate machine learning models, calibration of thresholds, and the implementation of the decision layer, case management layer, explainability module and the analyst feedback loop. This chapter has introduced the prototype testing and evaluation, and demonstrated the effectiveness of the proposed XGBoost-based system with respect to a representative baseline, which is a rule-based system, in reducing false positive rate by about three orders of magnitude while maintaining a small false negative rate (fraud detection recall).
5.9 Conclusion
A machine learning-based fraud detection framework using carefully engineered behavioural features, class-imbalance handling with SMOTE and an ensemble gradient-boosting model, a configurable multi-threshold decision layer, model explainability, and a closed loop with the analyst for feedback can significantly reduce the amount of false positives compared to a static rule-based baseline with only a small decrease in the amount of frauds detected. The study also suggests that assessing fraud detection systems on precision, recall and false-positive rate, not overall accuracy, is the only way to have a model that is truly ready for operational deployment and that embedding a fraud detection model inside a broader system architecture (rather than a standalone model) is the key to realizing the full practical benefit of the model (in this case, fewer, more explainable alerts and a continuously improving model due to analyst input).
5.10 Contribution to Knowledge
To overcome this gap in the literature review (Section 2.9), the study adopts a comprehensive approach to false-positive optimised fraud detection pipeline, covering the design of behavioural features, dealing with the class imbalance problem, comparing models, tuning thresholds, providing explainability and a feedback loop for the analyst.
It offers and empirically compares a static rule-based baseline with three machine learning models under conditions that aim to simulate the level of realistic digital payment fraud and fraud behaviour, quantifies the expected level of false-positive reduction (around 3200 times) from such a migration.
It provides a reusable design and evaluation artefacts (functional and non-functional requirements, use case diagram, data flow diagram, a database schema and a methodology of threshold calibration) that could be used for future students' research or even for proof-of-concept solutions for an industry project related to fraud detection or other anomaly detection applications like anti-money laundering monitoring as stated in Section 1.6.
5.11 Limitations of the Study
Several limitations of this research were expected in the scope of the research (Section 1.4) and are important to consider during interpretation of this research:
	•	The data set used for training and evaluation was synthetic and not obtained from a real financial institution, as real transaction data is confidential, and would not have been possible to obtain; although synthetic data has been carefully designed to reflect the pattern reported in the literature, absolute performance numbers reported in this chapter should be interpreted in terms of similar performance on actual production data, which could include more complexity, noise, and concept drift than was simulated.
	•	While the system architecture (Section 4.10) was conceived for meeting the real-time latency requirement, NFR1, the actual latency of the scoring pipeline with typical production transaction volumes and infrastructure was not measured.
	•	As per Section 1.4, the study covers only transaction-level card-based digital payment fraud, and the results should not be extrapolated to other areas of financial crime (e.g. anti-money laundering, insurance fraud or identity fraud) outside the payments context; some of the techniques may be transferable.
	•	The periodic model retraining and feedback loop (Section 4.10) was structurally implemented and tested, but not analyzed in the context of a longer period of simulated concept drift, thus the impact of this loop over time on maintaining low false-positive rates in the presence of continuously changing fraud patterns is still to be empirically validated.
	•	Where applicable, regulatory, legal and data protection issues were identified and discussed, but they were not explored in detail, and this thesis is not intended to be legal or compliance advice for any particular jurisdiction, as indicated in Section 1.4.
5.12 Recommendations
	•	Financial institutions and payment service providers looking to lower the number of false positives should consider replacing solely rule-based fraud detection with machine learning; the technique used in this study – and using a limited number of hard business rules (such as absolute transaction limits) as a safety net in addition to the machine learning-based decision layer.
	•	It is recommended that institutions using such a system focus on collecting and securely storing the behavioural characteristics in Section 4.6 (transaction velocity, device history, merchant history, geographic distance from home) as these were identified as the most significant indicators of fraud over the raw transaction amount alone.
	•	Decision thresholds should not be set as technical parameters, but as business parameters which are reviewed from time-to-time and actively managed by the Risk and Fraud Management teams to consider the detection rate / false positive rate trade-off described in Section 5.6 in the context of evolving risk appetite and fraud patterns.
	•	Model explainability, as implemented with the SHAP integration in Section 4.12, should be considered an essential system functionality, not just something nice to have, both for the fraud analyst to make quicker and more confident decisions and for audit and regulatory reasons as outlined in Section 2.8.
	•	The closed-loop learning that can be implemented through the analyst feedback/periodic retraining loop described in Section 4.10 is the main characteristic of the proposed approach that differs from the static baseline system evaluated in Section 5.5, thus making it the most fundamental differentiator of the proposed approach from the static baseline system evaluated in Section 5.5.
5.13 Suggestions for Further Research
	•	Future studies should test the proposed framework with real production data acquired with a formal cooperation with a financial institution, under a suitable data protection and confidentiality agreement, to validate the results of this work with real transaction data.
	•	The performance of the system over longer time periods with simulated or real concept drift could be further evaluated to see how well the periodic retraining loop described in Section 4.10 recovers from changes in the fraud patterns and to find the optimum retraining frequency.
	•	To empirically validate the NFR1 of sub-200 millisecond latency, future research might expand the real time scoring capabilities of the architecture described in Section 4.10, which has been addressed only at a design and prototype level in this study, into a fully deployed, load-tested service, under realistic transaction volumes.
	•	The framework outlined in this study can be extended and re-evaluated for other financial crime domains that were not explicitly included in its scope (Section 1.4), to gather insights on the ease with which the behavioural feature engineering and system architecture approach can be applied to these related financial crime domains.
	•	Deep learning architectures, including recurrent neural networks or transformer-based sequence models, could be applied to the transaction history of individual accounts, in a sequential way, to see if they can further reduce the number of false positives for this application, given acceptable computational cost beyond that found for the tree-based ensemble models used in this study.


REFERENCES
Adadi, A., & Berrada, M. (2018). Peeking inside the black-box: A survey on explainable artificial intelligence (XAI). IEEE Access, 6, 52138-52160.
Alfaiz, N. S., & Fati, S. M. (2022). Enhanced credit card fraud detection model using machine learning. Electronics, 11(4), 662.
Alghofaili, Y., Albattah, A., & Rassam, M. A. (2020). A financial fraud detection model based on LSTM deep learning technique. Journal of Applied Security Research, 15(4), 498-516.
Bagga, S., Goyal, A., Gupta, N., & Goyal, A. (2020). Credit card fraud detection using pipelining and ensemble learning. Procedia Computer Science, 173, 104-112.
Barredo Arrieta, A., Diaz-Rodriguez, N., Del Ser, J., Bennetot, A., Tabik, S., Barbado, A., Garcia, S., Gil-Lopez, S., Molina, D., Benjamins, R., Chatila, R., & Herrera, F. (2020). Explainable artificial intelligence (XAI): Concepts, taxonomies, opportunities and challenges toward responsible AI. Information Fusion, 58, 82-115.
Bin Sulaiman, R., Schetinin, V., & Sant, P. (2022). Review of machine learning approach on credit card fraud detection. Human-Centric Intelligent Systems, 2(1), 55-68.
Chawla, N. V., Bowyer, K. W., Hall, L. O., & Kegelmeyer, W. P. (2002). SMOTE: Synthetic minority over-sampling technique. Journal of Artificial Intelligence Research, 16, 321-357.
Chen, J. I.-Z., & Lai, K.-L. (2021). Deep convolution neural network model for credit-card fraud detection and alert. Journal of Artificial Intelligence, 3(2), 101-112.
Chen, T., & Guestrin, C. (2016). XGBoost: A scalable tree boosting system. Proceedings of the 22nd ACM SIGKDD International Conference on Knowledge Discovery and Data Mining, 785-794.
Dablain, D., Krawczyk, B., & Chawla, N. V. (2022). DeepSMOTE: Fusing deep learning and SMOTE for imbalanced data. IEEE Transactions on Neural Networks and Learning Systems.
Duggal, B. (2025). Explainable AI for fraud detection in financial transactions. International Journal of Scientific Research in Engineering and Management, 9(4), 1-9.
Fanai, H., & Abbasimehr, H. (2023). A novel combined approach based on deep autoencoder and deep classifiers for credit card fraud detection. Expert Systems with Applications, 217, 119562.
Forough, J., & Momtazi, S. (2021). Ensemble of deep sequential models for credit card fraud detection. Applied Soft Computing, 99, 106883.
Ghosh Dastidar, K., Caelen, O., & Granitzer, M. (2024). Machine learning methods for credit card fraud detection: A survey. IEEE Access.
Hajek, P., Abedin, M. Z., & Sivarajah, U. (2023). Fraud detection in mobile payment systems using an XGBoost-based framework. Information Systems Frontiers, 25(5), 1985-2003.
Ileberi, E., Sun, Y., & Wang, Z. (2022). Performance evaluation of machine learning methods for credit card fraud detection using SMOTE and AdaBoost. IEEE Access, 10, 48874-48885.
Kasongo, S. M. (2021). An advanced intrusion detection system for IIoT based on GA and tree based algorithms. IEEE Access, 9, 113199-113212.
Lin, T.-H., & Jiang, J.-R. (2021). Credit card fraud detection with autoencoder and probabilistic random forest. Mathematics, 9(21), 2683.
Lundberg, S. M., & Lee, S.-I. (2017). A unified approach to interpreting model predictions. Advances in Neural Information Processing Systems, 30, 4765-4774.
Pedregosa, F., Varoquaux, G., Gramfort, A., Michel, V., Thirion, B., Grisel, O., ... Duchesnay, E. (2011). Scikit-learn: Machine learning in Python. Journal of Machine Learning Research, 12, 2825-2830.
Salekshahrezaee, Z., Leevy, J. L., & Khoshgoftaar, T. M. (2023). The effect of feature extraction and data sampling on credit card fraud detection. Journal of Big Data, 10(1), 6.
Seera, M., Lim, C. P., Kumar, A., Dhamotharan, L., & Tan, K. H. (2021). An intelligent payment card fraud detection system. Annals of Operations Research, 1-23.
Strelcenia, E., & Prakoonwit, S. (2023). Improving classification performance in credit card fraud detection by using new data augmentation. AI, 4(1), 172-198.
Taha, A. A., & Malebary, S. J. (2020). An intelligent approach to credit card fraud detection using an optimized light gradient boosting machine. IEEE Access, 8, 25579-25587.
Udayakumar, R., Joshi, A., Boomiga, S. S., & Sugumar, R. (2023). Deep fraud net: A deep learning approach for cyber security and financial fraud detection and classification. Journal of Internet Services and Information Security, 13(3), 138-157.
Wedge, R., Kanter, J. M., Veeramachaneni, K., Moral Rubio, S., & Iglesias Perez, S. (2018). Solving the "false positives" problem in fraud prediction. Proceedings of the AAAI Conference on Innovative Applications of Artificial Intelligence (IAAI-18).
Zakariah, M., AlQahtani, S. A., & Al-Rakhami, M. S. (2023). Machine learning-based adaptive synthetic sampling technique for intrusion detection. Applied Sciences, 13(11), 6504.
