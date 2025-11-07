/**
 * PetShop Marketplace App
 * React Native + TypeScript
 */

import React from 'react';
import {
  SafeAreaView,
  ScrollView,
  View,
  Text,
  StatusBar,
  StyleSheet,
  TouchableOpacity,
  Dimensions,
  Alert,
} from 'react-native';

const {width} = Dimensions.get('window');
const CARD_WIDTH = (width - 48) / 2;

// TODO: React Native paketlerini yükledikten sonra aktif edin
// import AppNavigator from './src/navigation/AppNavigator';
// import ApiService from './src/services/ApiService';

const App: React.FC = () => {
  return (
    <SafeAreaView style={styles.container}>
      <StatusBar barStyle="dark-content" backgroundColor="#f8f9fa" />
      <ScrollView contentContainerStyle={styles.scrollContent}>
        
        {/* Header */}
        <View style={styles.header}>
          <Text style={styles.title}>PetShop Marketplace</Text>
          <Text style={styles.subtitle}>Mobil Uygulama</Text>
        </View>

        {/* Info Banner */}
        <View style={styles.infoBanner}>
          <Text style={styles.infoTitle}>🚀 Kurulum Gerekli</Text>
          <Text style={styles.infoText}>
            Bu uygulamayı çalıştırmak için şu adımları izleyin:
          </Text>
          <Text style={styles.stepText}>
            1. npm install (dependencies yüklemek için){'\n'}
            2. npm run android veya npm run ios
          </Text>
        </View>

        {/* Features Preview */}
        <View style={styles.featuresContainer}>
          <Text style={styles.sectionTitle}>Ana Hizmetlerimiz</Text>
          <View style={styles.grid}>
            {[
              {title: 'Satış Platform', color: '#3b82f6', icon: '🛍️'},
              {title: 'Veteriner Hizmeti', color: '#22c55e', icon: '🩺'},
              {title: 'Kayıp Pet', color: '#f97316', icon: '🔍'},
              {title: 'Çiftleştirme', color: '#a855f7', icon: '❤️'},
            ].map((feature, index) => (
              <TouchableOpacity
                key={index}
                style={[styles.card, {borderLeftColor: feature.color}]}
                onPress={() => Alert.alert(feature.title, 'Yakında eklenecek...')}>
                <Text style={styles.cardIcon}>{feature.icon}</Text>
                <Text style={styles.cardTitle}>{feature.title}</Text>
              </TouchableOpacity>
            ))}
          </View>
        </View>

        {/* A1 Special Feature */}
        <TouchableOpacity
          style={styles.aiCard}
          onPress={() => Alert.alert('AI Asistan', 'Yakında eklenecek...')}>
          <View style={styles.aiIcon}>
            <Text style={styles.aiText}>A1</Text>
          </View>
          <View style={styles.aiContent}>
            <Text style={styles.aiTitle}>AI Asistan</Text>
            <Text style={styles.aiSubtitle}>Akıllı destek ve öneriler</Text>
          </View>
        </TouchableOpacity>

        {/* Installation Instructions */}
        <View style={styles.instructions}>
          <Text style={styles.instructionsTitle}>📱 Kurulum Talimatları</Text>
          <Text style={styles.instructionsText}>
            mobile/react-native dizininde:{'\n\n'}
            npm install{'\n'}
            npm run android{'\n\n'}
            Detaylı bilgi için:{'\n'}
            mobile/react-native/README.md
          </Text>
        </View>

      </ScrollView>
    </SafeAreaView>
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f8f9fa',
  },
  scrollContent: {
    padding: 16,
    paddingBottom: 32,
  },
  header: {
    marginBottom: 24,
    alignItems: 'center',
  },
  title: {
    fontSize: 28,
    fontWeight: 'bold',
    color: '#1f2937',
    marginBottom: 8,
  },
  subtitle: {
    fontSize: 16,
    color: '#6b7280',
  },
  infoBanner: {
    backgroundColor: '#dbeafe',
    borderRadius: 12,
    padding: 16,
    marginBottom: 24,
    borderLeftWidth: 4,
    borderLeftColor: '#3b82f6',
  },
  infoTitle: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#1e40af',
    marginBottom: 8,
  },
  infoText: {
    fontSize: 14,
    color: '#1e40af',
    marginBottom: 8,
  },
  stepText: {
    fontSize: 13,
    color: '#1e40af',
    fontFamily: 'monospace',
  },
  featuresContainer: {
    marginBottom: 24,
  },
  sectionTitle: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#1f2937',
    marginBottom: 16,
  },
  grid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    justifyContent: 'space-between',
  },
  card: {
    width: CARD_WIDTH,
    backgroundColor: '#fff',
    borderRadius: 16,
    padding: 16,
    marginBottom: 12,
    borderLeftWidth: 4,
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: {width: 0, height: 2},
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  cardIcon: {
    fontSize: 32,
    marginBottom: 8,
  },
  cardTitle: {
    fontSize: 14,
    fontWeight: 'bold',
    color: '#1f2937',
    textAlign: 'center',
  },
  aiCard: {
    flexDirection: 'row',
    backgroundColor: '#6366f1',
    borderRadius: 20,
    padding: 20,
    marginBottom: 24,
    alignItems: 'center',
    shadowColor: '#6366f1',
    shadowOffset: {width: 0, height: 4},
    shadowOpacity: 0.3,
    shadowRadius: 8,
    elevation: 8,
  },
  aiIcon: {
    width: 56,
    height: 56,
    borderRadius: 14,
    backgroundColor: 'rgba(255,255,255,0.2)',
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 16,
  },
  aiText: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#fff',
  },
  aiContent: {
    flex: 1,
  },
  aiTitle: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#fff',
    marginBottom: 4,
  },
  aiSubtitle: {
    fontSize: 14,
    color: 'rgba(255,255,255,0.9)',
  },
  instructions: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 16,
    borderWidth: 1,
    borderColor: '#e5e7eb',
  },
  instructionsTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#1f2937',
    marginBottom: 8,
  },
  instructionsText: {
    fontSize: 13,
    color: '#4b5563',
    lineHeight: 20,
  },
});

export default App;

